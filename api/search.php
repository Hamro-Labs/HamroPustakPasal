<?php
/**
 * API: Search Products and Books
 * Supports both Nepali and English searching with UTF-8 encoding
 * Returns product suggestions for search autocomplete or full search results with pagination
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    exit(0);
}

// Ensure UTF-8 output
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

require_once '../includes/db.php';
require_once '../includes/auth.php';

/**
 * Send JSON response and exit
 */
function sendJsonResponse($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$response = ['success' => false, 'data' => [], 'pagination' => []];

try {
    $mode = isset($_GET['mode']) ? $_GET['mode'] : 'suggestions'; // suggestions, full
    $query_raw = isset($_GET['q']) ? trim($_GET['q']) : '';
    $category_param = isset($_GET['category']) ? sanitize($conn, $_GET['category']) : (isset($_GET['type']) ? sanitize($conn, $_GET['type']) : 'all');
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    // Mapping category parameter to system types
    $type = 'all';
    $specific_category = '';

    if ($category_param === 'books') {
        $type = 'books';
    } elseif ($category_param === 'stationery' || $category_param === 'items') {
        $type = 'items';
    } elseif ($category_param === 'academic' || $category_param === 'fiction') {
        $type = 'books';
        $specific_category = $category_param;
    }

    if ((function_exists('mb_strlen') ? mb_strlen($query_raw) : strlen($query_raw)) < 1) {
        if ($mode === 'suggestions') {
            echo json_encode(['success' => true, 'suggestions' => [], 'products' => []]);
            exit;
        }
    }

    $search_term = sanitize($conn, $query_raw);
    $like = "%$search_term%";
    
    // --- MODE: SUGGESTIONS (Autocomplete) ---
    if ($mode === 'suggestions') {
        $final_suggestions = [];
        $final_products = [];
        
        // 1. Fetch Text Suggestions (Titles)
        $text_sql_parts = [];
        if ($type === 'all' || $type === 'books') {
            $books_cond = "title LIKE '$like' AND is_active = 1";
            if ($specific_category) {
                $books_cond .= " AND (SELECT name FROM book_categories WHERE id = books.category_id) LIKE '%$specific_category%'";
            }
            $text_sql_parts[] = "(SELECT title as text FROM books WHERE $books_cond LIMIT 5)";
        }
        if ($type === 'all' || $type === 'items') {
            $text_sql_parts[] = "(SELECT item_name as text FROM items WHERE item_name LIKE '$like' AND is_active = 1 LIMIT 5)";
        }

        if (!empty($text_sql_parts)) {
            $text_sql = implode(" UNION ", $text_sql_parts) . " LIMIT 6";
            $text_res = $conn->query($text_sql);
            if ($text_res) {
                while($row = $text_res->fetch_assoc()) {
                    $final_suggestions[] = $row['text'];
                }
            }
        }

        // 2. Fetch Product Previews
        $prod_sql_parts = [];
        if ($type === 'all' || $type === 'books') {
             $books_cond = "title LIKE '$like' AND is_active = 1";
             if ($specific_category) {
                 $books_cond .= " AND (SELECT name FROM book_categories WHERE id = books.category_id) LIKE '%$specific_category%'";
             }
            $prod_sql_parts[] = "SELECT id, title, price, discount_price, CONCAT('assets/images/books/', COALESCE(cover_image, 'default.jpg')) as image, 'book' as type FROM books WHERE $books_cond";
        }
        if ($type === 'all' || $type === 'items') {
            $prod_sql_parts[] = "SELECT id, item_name as title, price, discount_price, CONCAT('assets/images/products/', COALESCE(image_url, 'default.jpg')) as image, 'item' as type FROM items WHERE item_name LIKE '$like' AND is_active = 1";
        }

        if (!empty($prod_sql_parts)) {
            $prod_sql = implode(" UNION ", $prod_sql_parts) . " LIMIT 4";
            $prod_res = $conn->query($prod_sql);
            if ($prod_res) {
                while($row = $prod_res->fetch_assoc()) {
                    $row['final_price'] = ($row['discount_price'] > 0 && $row['discount_price'] < $row['price']) ? $row['discount_price'] : $row['price'];
                    $final_products[] = $row;
                }
            }
        }

        sendJsonResponse([
            'success' => true,
            'suggestions' => array_values(array_unique($final_suggestions)),
            'products' => $final_products
        ]);
    }

    // --- MODE: FULL (Search Results) ---
    $union_parts = [];
    
    if ($type === 'all' || $type === 'books') {
        $books_cond = "(b.title LIKE '$like' OR b.author LIKE '$like' OR b.description LIKE '$like' OR b.search_keywords LIKE '$like' OR bc.name LIKE '$like')";
        if ($specific_category) {
            $books_cond .= " AND (bc.name LIKE '%$specific_category%' OR parent_cat.name LIKE '%$specific_category%')";
        }
        
        $union_parts[] = "
            SELECT 
                b.id, b.title, b.author, b.price, b.discount_price, 
                CONCAT('assets/images/books/', COALESCE(b.cover_image, 'default.jpg')) as image_url, 
                b.stock, 'book' as type, b.is_best_seller, b.description as short_description,
                bc.name as category_name
            FROM books b
            LEFT JOIN book_categories bc ON b.category_id = bc.id
            LEFT JOIN book_categories parent_cat ON bc.parent_id = parent_cat.id
            WHERE b.is_active = 1 AND $books_cond
        ";
    }

    if ($type === 'all' || $type === 'items') {
        $union_parts[] = "
            SELECT id, item_name as title, author, price, discount_price, 
            CONCAT('assets/images/products/', COALESCE(image_url, 'default.jpg')) as image_url, 
            stock, 'item' as type, is_featured as is_best_seller, short_description,
            (SELECT category_name FROM categories WHERE id = items.category_id) as category_name
            FROM items WHERE is_active = 1 AND (item_name LIKE '$like' OR author LIKE '$like' OR brand LIKE '$like' OR short_description LIKE '$like')
        ";
    }

    if (empty($union_parts)) {
        throw new Exception("No search targets available.");
    }

    $union_sql = implode(" UNION ALL ", $union_parts);
    $count_res = $conn->query("SELECT COUNT(*) as total FROM ($union_sql) as c");
    $total_count = $count_res ? $count_res->fetch_assoc()['total'] : 0;

    $final_sql = "SELECT * FROM ($union_sql) as combined ORDER BY is_best_seller DESC, title ASC LIMIT $limit OFFSET $offset";
    $result = $conn->query($final_sql);
    $data = [];
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
             $row['final_price'] = ($row['discount_price'] > 0 && $row['discount_price'] < $row['price']) ? $row['discount_price'] : $row['price'];
             $data[] = $row;
        }
    }

    sendJsonResponse([
        'success' => true,
        'data' => $data,
        'total_count' => $total_count,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => ceil($total_count / $limit),
            'has_next' => $page < ceil($total_count / $limit),
            'has_prev' => $page > 1
        ]
    ]);

} catch (Exception $e) {
    sendJsonResponse(['success' => false, 'message' => $e->getMessage(), 'data' => []]);
}