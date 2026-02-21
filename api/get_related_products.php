<?php
// api/get_related_products.php - Get related products for a WhatsApp message
require_once '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_GET['message_id'])) {
    echo json_encode(['error' => 'Message ID required']);
    exit;
}

$message_id = (int)$_GET['message_id'];

// Get the message
$stmt = $conn->prepare("SELECT message FROM whatsapp_messages WHERE id = ?");
$stmt->bind_param("i", $message_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['error' => 'Message not found']);
    exit;
}

$message = $result->fetch_assoc()['message'];

// Function to find related products from message
function find_related_products($conn, $message) {
    $products = [];

    // Extract potential IDs
    preg_match_all('/\b\d{1,10}\b/', $message, $matches);
    $potential_ids = array_unique($matches[0]);

    // Check for "Book" vs "Item" context
    $is_book_context = stripos($message, 'Book') !== false || stripos($message, 'ISBN') !== false;
    $is_item_context = stripos($message, 'Item') !== false || stripos($message, 'Product') !== false;

    if (!empty($potential_ids)) {
        $ids_str = implode(',', array_map('intval', $potential_ids));
        
        // 1. Search Books
        if ($is_book_context || !$is_item_context) {
            $books_res = $conn->query("SELECT id, title as name, price, stock, 'book' as type, 
                                     CONCAT('../assets/images/books/', cover_image) as image_url 
                                     FROM books WHERE id IN ($ids_str)");
            if ($books_res) {
                while ($row = $books_res->fetch_assoc()) {
                    $products[] = $row;
                }
            }
        }

        // 2. Search Items
        if ($is_item_context || !$is_book_context) {
            $items_res = $conn->query("SELECT id, item_name as name, price, stock, 'item' as type,
                                      CONCAT('../assets/images/products/', image_url) as image_url
                                      FROM items WHERE id IN ($ids_str) AND is_active = 1");
            if ($items_res) {
                while ($row = $items_res->fetch_assoc()) {
                    $products[] = $row;
                }
            }
        }
    }

    // Keyword matching fallback
    if (empty($products)) {
        $keywords = preg_split('/\s+/', strtolower($message));
        $keywords = array_filter($keywords, function($word) {
            return strlen($word) > 2 && !in_array($word, ['the', 'and', 'for', 'are', 'but', 'not', 'you', 'all', 'can', 'had', 'her', 'was', 'one', 'our', 'out', 'day', 'get', 'has', 'him', 'his', 'how', 'its', 'may', 'new', 'now', 'old', 'see', 'two', 'way', 'who', 'boy', 'did', 'has', 'let', 'put', 'say', 'she', 'too', 'use', 'book', 'product', 'item', 'price', 'npr']);
        });

        if (!empty($keywords)) {
            $like_conditions_items = [];
            $like_conditions_books = [];
            $params = [];
            
            foreach ($keywords as $keyword) {
                $like_conditions_items[] = "item_name LIKE ?";
                $like_conditions_books[] = "title LIKE ?";
                $params[] = "%$keyword%";
            }
            
            // Search Items
            $sql_items = "SELECT id, item_name as name, price, stock, 'item' as type,
                         CONCAT('../assets/images/products/', image_url) as image_url
                         FROM items WHERE is_active = 1 AND (" . implode(' OR ', $like_conditions_items) . ") LIMIT 3";
            
            $stmt = $conn->prepare($sql_items);
            if ($stmt) {
                $stmt->bind_param(str_repeat('s', count($params)), ...$params);
                $stmt->execute();
                $res = $stmt->get_result();
                while ($row = $res->fetch_assoc()) { $products[] = $row; }
            }

            // Search Books
            $sql_books = "SELECT id, title as name, price, stock, 'book' as type,
                         CONCAT('../assets/images/books/', cover_image) as image_url
                         FROM books WHERE (" . implode(' OR ', $like_conditions_books) . ") LIMIT 3";
            
            $stmt = $conn->prepare($sql_books);
            if ($stmt) {
                $stmt->bind_param(str_repeat('s', count($params)), ...$params);
                $stmt->execute();
                $res = $stmt->get_result();
                while ($row = $res->fetch_assoc()) { $products[] = $row; }
            }
        }
    }

    return $products;
}

$products = find_related_products($conn, $message);

echo json_encode(['products' => $products]);
?>