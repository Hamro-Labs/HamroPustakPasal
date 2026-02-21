<?php
/**
 * includes/db.php - Database Connection and Helper Functions
 * Hamro Pustak Pasal - Stationery Shop
 */

// Load Configuration (which also loads .env)
require_once __DIR__ . '/config.php';

$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'inventory_db';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$charset = getenv('DB_CHARSET') ?: 'utf8mb4';

// Enable mysqli error reporting if available
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
}

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset($charset);
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
} catch (\mysqli_sql_exception $e) {
    die("Database connection failed. Please check your database configuration.");
}


// Base URL configuration removed

// ============================================
// SECURITY FUNCTIONS
// ============================================

function sanitize($conn, $input) {
    if ($input === null) return null;
    return mysqli_real_escape_string($conn, trim($input));
}

function sanitize_html($input) {
    return htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
}

function generate_slug($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return $text;
}

function get_setting($conn, $key, $default = '') {
    $stmt = $conn->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result ? $result['setting_value'] : $default;
}

function set_setting($conn, $key, $value) {
    $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param("sss", $key, $value, $value);
    return $stmt->execute();
}

// ============================================
// CATEGORY FUNCTIONS
// ============================================

function get_categories($conn, $active_only = true) {
    // Check if is_active column exists
    $check = $conn->query("SHOW COLUMNS FROM categories LIKE 'is_active'");
    $has_is_active = $check->num_rows > 0;
    
    $sql = "SELECT * FROM categories";
    if ($active_only && $has_is_active) {
        $sql .= " WHERE is_active = 1";
    } elseif ($active_only) {
        $sql .= " WHERE 1=1";
    }
    $sql .= " ORDER BY sort_order ASC, category_name ASC";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_category_by_id($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_subcategories($conn, $category_id = 0, $active_only = true) {
    // Check if is_active column exists
    $check = $conn->query("SHOW COLUMNS FROM subcategories LIKE 'is_active'");
    $has_is_active = $check->num_rows > 0;
    
    $sql = "SELECT s.*, c.category_name FROM subcategories s 
            LEFT JOIN categories c ON s.category_id = c.id WHERE 1=1";
    
    if ($category_id > 0) {
        $sql .= " AND s.category_id = $category_id";
    }
    if ($active_only && $has_is_active) {
        $sql .= " AND s.is_active = 1";
    }
    $sql .= " ORDER BY s.sort_order ASC, s.subcategory_name ASC";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_subcategory_by_id($conn, $id) {
    $stmt = $conn->prepare("SELECT s.*, c.category_name FROM subcategories s 
                           LEFT JOIN categories c ON s.category_id = c.id WHERE s.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ============================================
// PRODUCT FUNCTIONS
// ============================================

function get_all_items($conn, $limit = 0, $category_id = 0, $search = '', $order_by = 'created_at DESC') {
    // Check if is_active column exists
    $check = $conn->query("SHOW COLUMNS FROM items LIKE 'is_active'");
    $has_is_active = $check->num_rows > 0;
    
    $sql = "SELECT items.*, categories.category_name 
            FROM items 
            LEFT JOIN categories ON items.category_id = categories.id ";
    
    $where = [];
    $params = [];
    $types = "";

    if ($has_is_active) {
        $where[] = "items.is_active = 1";
    }
    
    if ($category_id > 0) {
        $where[] = "items.category_id = ?";
        $params[] = $category_id;
        $types .= "i";
    }
    
    if (!empty($search)) {
        $search_term = "%$search%";
        $where[] = "(items.item_name LIKE ? 
                   OR items.author LIKE ? 
                   OR items.publisher LIKE ? 
                   OR items.company LIKE ? 
                   OR items.brand LIKE ? 
                   OR items.isbn LIKE ?
                   OR items.description LIKE ?)";
        for ($i = 0; $i < 7; $i++) {
            $params[] = $search_term;
            $types .= "s";
        }
    }
    
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    
    // Note: order_by is still concatenated because you can't bind column names.
    // However, we should validate it against a whitelist.
    $allowed_orders = ['created_at DESC', 'item_name ASC', 'price ASC', 'price DESC'];
    if (!in_array($order_by, $allowed_orders)) {
        $order_by = 'created_at DESC';
    }
    $sql .= " ORDER BY items.$order_by";
    
    if ($limit > 0) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
        $types .= "i";
    }
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}


function get_item_by_id($conn, $id) {
    $stmt = $conn->prepare("SELECT items.*, categories.category_name, subcategories.subcategory_name,
                           suppliers.supplier_name,
                           COALESCE(items.discount_price, items.price) as final_price
                           FROM items 
                           LEFT JOIN categories ON items.category_id = categories.id
                           LEFT JOIN subcategories ON items.subcategory_id = subcategories.id
                           LEFT JOIN suppliers ON items.supplier_id = suppliers.id
                           WHERE items.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_items_with_filters($conn, $filters = [], $limit = 12, $offset = 0) {
    // Check if is_active column exists
    $check = $conn->query("SHOW COLUMNS FROM items LIKE 'is_active'");
    $has_is_active = $check->num_rows > 0;
    
    $where = $has_is_active ? ["items.is_active = 1"] : ["1=1"];
    $params = [];
    $types = '';
    
    if (!empty($filters['category_id'])) {
        $where[] = "items.category_id = ?";
        $params[] = $filters['category_id'];
        $types .= 'i';
    }
    
    if (!empty($filters['subcategory_id'])) {
        $where[] = "items.subcategory_id = ?";
        $params[] = $filters['subcategory_id'];
        $types .= 'i';
    }
    
    if (!empty($filters['min_price'])) {
        $where[] = "items.price >= ?";
        $params[] = $filters['min_price'];
        $types .= 'd';
    }
    
    if (!empty($filters['max_price'])) {
        $where[] = "items.price <= ?";
        $params[] = $filters['max_price'];
        $types .= 'd';
    }
    
    if (!empty($filters['search'])) {
        $search = sanitize($conn, $filters['search']);
        $where[] = "(items.item_name LIKE '%$search%' OR items.author LIKE '%$search%' 
                    OR items.publisher LIKE '%$search%' OR items.company LIKE '%$search%' 
                    OR items.brand LIKE '%$search%' OR items.isbn LIKE '%$search%'
                    OR items.description LIKE '%$search%')";
    }
    
    if (!empty($filters['brand'])) {
        $brand = sanitize($conn, $filters['brand']);
        $where[] = "(items.brand = '$brand' OR items.company = '$brand')";
    }
    
    if (!empty($filters['featured']) && $has_is_active) {
        $where[] = "items.is_featured = 1";
    }
    
    if (!empty($filters['discounted'])) {
        $where[] = "items.discount_price > 0 AND items.discount_price < items.price";
    }
    
    // Sorting
    $order_by = "items.created_at DESC";
    if (!empty($filters['sort'])) {
        switch ($filters['sort']) {
            case 'price_low': $order_by = "COALESCE(items.discount_price, items.price) ASC"; break;
            case 'price_high': $order_by = "COALESCE(items.discount_price, items.price) DESC"; break;
            case 'name': $order_by = "items.item_name ASC"; break;
            case 'newest': $order_by = "items.created_at DESC"; break;
            case 'popular': $order_by = "items.stock DESC"; break;
        }
    }
    
    $sql = "SELECT items.*, categories.category_name,
            COALESCE(items.discount_price, items.price) as final_price,
            (SELECT AVG(rating) FROM reviews WHERE item_id = items.id AND is_active = 1) as avg_rating,
            (SELECT COUNT(*) FROM reviews WHERE item_id = items.id AND is_active = 1) as review_count
            FROM items 
            LEFT JOIN categories ON items.category_id = categories.id";
    
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    
    $sql .= " ORDER BY $order_by LIMIT $limit OFFSET $offset";
    
    if (!empty($params)) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_featured_items($conn, $limit = 6) {
    // Check if is_featured and is_active columns exist
    $check = $conn->query("SHOW COLUMNS FROM items LIKE 'is_featured'");
    $has_featured = $check->num_rows > 0;
    $check = $conn->query("SHOW COLUMNS FROM items LIKE 'is_active'");
    $has_active = $check->num_rows > 0;
    
    $where = [];
    if ($has_featured) $where[] = "items.is_featured = 1";
    if ($has_active) $where[] = "items.is_active = 1";
    
    $sql = "SELECT items.*, categories.category_name,
            COALESCE(items.discount_price, items.price) as final_price
            FROM items 
            LEFT JOIN categories ON items.category_id = categories.id";
    
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    
    $sql .= " ORDER BY items.created_at DESC LIMIT $limit";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_related_items($conn, $category_id, $item_id, $limit = 4) {
    // Check if is_active column exists
    $check = $conn->query("SHOW COLUMNS FROM items LIKE 'is_active'");
    $has_active = $check->num_rows > 0;
    
    $where = ["items.category_id = $category_id", "items.id != $item_id"];
    if ($has_active) $where[] = "items.is_active = 1 AND items.stock > 0";
    
    $sql = "SELECT items.*, categories.category_name,
            COALESCE(items.discount_price, items.price) as final_price
            FROM items 
            LEFT JOIN categories ON items.category_id = categories.id";
    
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    
    $sql .= " ORDER BY items.created_at DESC LIMIT $limit";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_brands_by_category($conn, $category_id = 0) {
    // Check if is_active column exists
    $check = $conn->query("SHOW COLUMNS FROM items LIKE 'is_active'");
    $has_active = $check->num_rows > 0;
    
    $sql = "SELECT DISTINCT brand, company FROM items WHERE (brand != '' OR company != '')";
    if ($has_active) $sql .= " AND is_active = 1";
    
    if ($category_id > 0) {
        $sql .= " AND category_id = $category_id";
    }
    $sql .= " ORDER BY brand ASC, company ASC";
    
    $result = $conn->query($sql);
    if ($result) {
        $brands = [];
        while ($row = $result->fetch_assoc()) {
            if (!empty($row['brand'])) $brands[] = $row['brand'];
            if (!empty($row['company']) && !in_array($row['company'], $brands)) $brands[] = $row['company'];
        }
        return array_unique($brands);
    }
    return [];
}

function search_items($conn, $search_term, $limit = 20) {
    // Check if is_active column exists
    $check = $conn->query("SHOW COLUMNS FROM items LIKE 'is_active'");
    $has_active = $check->num_rows > 0;
    
    $search = sanitize($conn, $search_term);
    $sql = "SELECT items.*, categories.category_name,
            COALESCE(items.discount_price, items.price) as final_price
            FROM items 
            LEFT JOIN categories ON items.category_id = categories.id
            WHERE (
                items.item_name LIKE '%$search%' OR items.author LIKE '%$search%' 
                OR items.publisher LIKE '%$search%' OR items.company LIKE '%$search%' 
                OR items.brand LIKE '%$search%' OR items.isbn LIKE '%$search%'
                OR items.sku LIKE '%$search%' OR items.description LIKE '%$search%'
            )";
    
    if ($has_active) {
        $sql .= " AND items.is_active = 1";
    }
    
    $sql .= " ORDER BY items.item_name ASC LIMIT $limit";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}


// ============================================
// ORDER FUNCTIONS
// ============================================

function generate_order_number($conn) {
    do {
        $order_number = 'HPP-' . date('Ymd') . '-' . str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
        $check = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE order_number = '$order_number'")->fetch_row()[0];
    } while ($check > 0);
    
    return $order_number;
}

function create_order($conn, $user_id, $cart_items, $total, $shipping_info = []) {
    $order_number = generate_order_number($conn);
    
    // Get user info
    $user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
    
    $subtotal = $total;
    $shipping_cost = $shipping_info['shipping_cost'] ?? 0;
    $total_amount = $subtotal + $shipping_cost;
    
    $shipping_name = sanitize($conn, $shipping_info['name'] ?? $user['name']);
    $shipping_phone = sanitize($conn, $shipping_info['phone'] ?? $user['phone']);
    $shipping_address = sanitize($conn, $shipping_info['address'] ?? $user['address']);
    $payment_method = sanitize($conn, $shipping_info['payment_method'] ?? 'cash');
    $delivery_notes = sanitize($conn, $shipping_info['notes'] ?? '');
    
    // Create order
    $stmt = $conn->prepare("INSERT INTO orders (
        order_number, user_id, subtotal, shipping_cost, total_amount,
        shipping_name, shipping_phone, shipping_address, payment_method, delivery_notes, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    
    $stmt->bind_param("sidddssss", $order_number, $user_id, $subtotal, $shipping_cost, $total_amount,
                      $shipping_name, $shipping_phone, $shipping_address, $payment_method);
    
    if (!$stmt->execute()) {
        return false;
    }
    
    $order_id = $conn->insert_id;
    
    // Create order items
    foreach ($cart_items as $item) {
        $item_id = $item['item_id'];
        $item_name = sanitize($conn, $item['item_name']);
        $sku = sanitize($conn, $item['sku']);
        $quantity = $item['quantity'];
        $unit_price = $item['discount_price'] ?? $item['price'];
        $total_price = $unit_price * $quantity;
        
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, item_id, item_name, sku, quantity, unit_price, total_price) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissidd", $order_id, $item_id, $item_name, $sku, $quantity, $unit_price, $total_price);
        $stmt->execute();
        
        // Update stock
        update_stock($conn, $item_id, $quantity, 'out', "Order #$order_number");
    }
    
    // Clear cart clear_cart($conn, $user_id);
    
    // Notify Admin
    try {
        $n_msg = "New Order #$order_number - NPR " . number_format($total_amount);
        $n_link = "orders.php?search=" . $order_number;
        $active_check = $conn->query("SELECT id FROM admin_notifications LIMIT 1"); // Check if table exists/is accessible
        
        if ($active_check) {
            $n_stmt = $conn->prepare("INSERT INTO admin_notifications (type, message, link) VALUES ('order', ?, ?)");
            $n_stmt->bind_param("ss", $n_msg, $n_link);
            $n_stmt->execute();
            
            // Push Notification (Both OneSignal and Local)
            if (file_exists(__DIR__ . '/push_helper.php')) {
                require_once __DIR__ . '/push_helper.php';
                send_system_notification($n_msg, $n_link);
            }
        }
    } catch (Exception $e) { /* Ignore */ }

    return $order_id;
}

function get_order_by_id($conn, $order_id, $user_id = 0) {
    $sql = "SELECT o.*, GROUP_CONCAT(oi.id) as item_ids FROM orders o 
            LEFT JOIN order_items oi ON o.id = oi.order_id WHERE o.id = $order_id";
    
    if ($user_id > 0) {
        $sql .= " AND o.user_id = $user_id";
    }
    
    $sql .= " GROUP BY o.id";
    $order = $conn->query($sql)->fetch_assoc();
    
    if ($order) {
        $order['items'] = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id")->fetch_all(MYSQLI_ASSOC);
    }
    
    return $order;
}

function get_user_orders($conn, $user_id) {
    $result = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function update_order_status($conn, $order_id, $status, $tracking = '') {
    $order_id = (int)$order_id;
    $status = sanitize($conn, $status);
    $tracking = sanitize($conn, $tracking);
    
    $params = [$status];
    $types = "s";
    $update_fields = "status = ?";
    
    if ($status === 'confirmed') {
        $update_fields .= ", confirmed_at = NOW()";
    } elseif ($status === 'shipped') {
        $update_fields .= ", shipped_at = NOW(), tracking_number = ?";
        $params[] = $tracking;
        $types .= "s";
    } elseif ($status === 'delivered') {
        $update_fields .= ", delivered_at = NOW(), payment_status = 'paid'";
    } elseif ($status === 'cancelled') {
        $update_fields .= ", cancelled_at = NOW()";
    }
    
    $params[] = $order_id;
    $types .= "i";
    
    $stmt = $conn->prepare("UPDATE orders SET $update_fields WHERE id = ?");
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    
    // If cancelled, restore stock
    if ($status === 'cancelled') {
        $items = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id")->fetch_all(MYSQLI_ASSOC);
        foreach ($items as $item) {
            update_stock($conn, $item['item_id'], $item['quantity'], 'in', "Order cancelled - Stock restored");
        }
    }
    // If delivered (Confirmed Sale), create record in Sales table
    elseif ($status === 'delivered') {
        // Check if sale already exists for this order to prevent duplicates
        // Note: orders table doesn't have sale_id, but sales table needs sale_number
        // We can check if we already processed this order by notes or a new column, but for now let's assume one-time action
        // Actually best way: Check if sales record exists with notes containing "Order #[order_number]"
        
        $order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
        
        // Safety check: Don't create duplicate sales
        $check_sale = $conn->query("SELECT id FROM sales WHERE notes LIKE '%Order #{$order['order_number']}%'");
        if ($check_sale->num_rows == 0) {
            
            // Get Items
            $o_items = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id")->fetch_all(MYSQLI_ASSOC);
            
            // Generate Sale Number
            $res = $conn->query("SELECT MAX(id) as max_id FROM sales");
            $max_id = ($res->fetch_assoc()['max_id'] ?? 0) + 1;
            $sale_number = 'SAL-ORD-' . date('Ymd') . '-' . str_pad($max_id, 4, '0', STR_PAD_LEFT);
            
            // Insert Sale
            $s_stmt = $conn->prepare("INSERT INTO sales (sale_number, user_id, customer_name, customer_phone, subtotal, discount_amount, tax_amount, total_amount, payment_method, payment_status, notes, created_by) VALUES (?, ?, ?, ?, ?, 0, 0, ?, ?, 'paid', ?, ?)");
            
            $u_id = $order['user_id'];
            $c_name = $order['shipping_name'];
            $c_phone = $order['shipping_phone'];
            $sub = $order['subtotal'];
            $tot = $order['total_amount'];
            $pm = $order['payment_method'];
            $notes = "Auto-converted from Order #{$order['order_number']}";
            $creator = $_SESSION['user_id'] ?? 0;
            
            $s_stmt->bind_param("sissddssi", $sale_number, $u_id, $c_name, $c_phone, $sub, $tot, $pm, $notes, $creator);
            $s_stmt->execute();
            $sale_id = $conn->insert_id;
            
            // Insert Sale Items
            foreach ($o_items as $oi) {
                // Map item_type
                $itype = $oi['item_type'] ?? 'item'; 
                
                $si_stmt = $conn->prepare("INSERT INTO sale_items (sale_id, item_id, item_type, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
                $si_stmt->bind_param("iisidd", $sale_id, $oi['item_id'], $itype, $oi['quantity'], $oi['unit_price'], $oi['total_price']);
                $si_stmt->execute();
                
                // NOTE: Stock was ALREADY deducted when Order was created (pending status).
                // So we do NOT deduct stock again here.
                // We just record the sale for accounting.
            }
        }
    }
}

// ============================================
// STOCK MANAGEMENT
// ============================================

function update_stock($conn, $item_id, $quantity, $type, $notes = '') {
    $item_id = (int)$item_id;
    $quantity = (int)$quantity;
    $type = sanitize($conn, $type);
    $notes = sanitize($conn, $notes);
    
    // Get current stock
    $current_stock = $conn->query("SELECT stock FROM items WHERE id = $item_id")->fetch_row()[0];
    
    if ($type === 'in') {
        $new_stock = $current_stock + $quantity;
    } else {
        $new_stock = $current_stock - $quantity;
    }
    
    $new_stock = max(0, $new_stock);
    
    // Update item stock
    $conn->query("UPDATE items SET stock = $new_stock WHERE id = $item_id");
    
    // Log the change
    $conn->query("INSERT INTO stock_logs (item_id, type, quantity, previous_stock, new_stock, reason) 
                 VALUES ($item_id, '$type', $quantity, $current_stock, $new_stock, '$notes')");
}

function get_stock_logs($conn, $item_id = 0, $limit = 50) {
    $sql = "SELECT sl.*, i.item_name FROM stock_logs sl 
            JOIN items i ON sl.item_id = i.id";
    
    if ($item_id > 0) {
        $sql .= " WHERE sl.item_id = $item_id";
    }
    
    $sql .= " ORDER BY sl.created_at DESC LIMIT $limit";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_low_stock_items($conn, $limit = 10) {
    // Check if is_active column exists
    $check = $conn->query("SHOW COLUMNS FROM items LIKE 'is_active'");
    $has_active = $check->num_rows > 0;
    
    $sql = "SELECT items.*, categories.category_name 
            FROM items 
            LEFT JOIN categories ON items.category_id = categories.id
            WHERE items.stock <= items.min_stock_level";
    
    if ($has_active) {
        $sql .= " AND items.is_active = 1";
    }
    
    $sql .= " ORDER BY items.stock ASC LIMIT $limit";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// ============================================
// REVIEWS FUNCTIONS
// ============================================

function get_reviews($conn, $item_id, $limit = 10) {
    $result = $conn->query("SELECT r.*, u.name as user_name 
                           FROM reviews r 
                           JOIN users u ON r.user_id = u.id 
                           WHERE r.item_id = $item_id AND r.is_active = 1
                           ORDER BY r.created_at DESC LIMIT $limit");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function add_review($conn, $item_id, $user_id, $rating, $title = '', $review_text = '') {
    $item_id = (int)$item_id;
    $user_id = (int)$user_id;
    $rating = max(1, min(5, (int)$rating));
    $title = sanitize($conn, $title);
    $review_text = sanitize($conn, $review_text);
    
    // Check if user already reviewed
    $check = $conn->query("SELECT id FROM reviews WHERE item_id = $item_id AND user_id = $user_id");
    if ($check->num_rows > 0) {
        return false;
    }
    
    $stmt = $conn->prepare("INSERT INTO reviews (item_id, user_id, rating, title, review_text) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $item_id, $user_id, $rating, $title, $review_text);
    return $stmt->execute();
}

function get_item_avg_rating($conn, $item_id) {
    $result = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as review_count 
                           FROM reviews WHERE item_id = $item_id AND is_active = 1");
    return $result->fetch_assoc();
}

// ============================================
// WISHLIST FUNCTIONS
// ============================================

function add_to_wishlist($conn, $user_id, $item_id, $type = 'item') {
    $user_id = (int)$user_id;
    $item_id = (int)$item_id;
    $type = ($type === 'book') ? 'book' : 'item';
    
    $conn->query("INSERT IGNORE INTO wishlist (user_id, item_id, item_type) VALUES ($user_id, $item_id, '$type')");
    return true;
}

function remove_from_wishlist($conn, $user_id, $item_id, $type = 'item') {
    $user_id = (int)$user_id;
    $item_id = (int)$item_id;
    $type = ($type === 'book') ? 'book' : 'item';
    
    $conn->query("DELETE FROM wishlist WHERE user_id = $user_id AND item_id = $item_id AND item_type = '$type'");
}

function get_wishlist_items($conn, $user_id) {
    $user_id = (int)$user_id;
    $sql = "(SELECT wishlist.*, items.item_name, items.price, items.discount_price, items.image_url, items.stock, categories.category_name,
                    COALESCE(items.discount_price, items.price) as final_price
             FROM wishlist 
             JOIN items ON wishlist.item_id = items.id
             LEFT JOIN categories ON items.category_id = categories.id
             WHERE wishlist.user_id = $user_id AND wishlist.item_type = 'item' AND items.is_active = 1)
            UNION ALL
            (SELECT wishlist.*, books.title as item_name, books.price, books.discount_price, books.cover_image as image_url, books.stock, bc.name as category_name,
                    COALESCE(books.discount_price, books.price) as final_price
             FROM wishlist 
             JOIN books ON wishlist.item_id = books.id
             LEFT JOIN book_categories bc ON books.category_id = bc.id
             WHERE wishlist.user_id = $user_id AND wishlist.item_type = 'book' AND books.is_active = 1)";
    
    $sql .= " ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function is_in_wishlist($conn, $user_id, $item_id, $type = 'item') {
    $user_id = (int)$user_id;
    $item_id = (int)$item_id;
    $type = ($type === 'book') ? 'book' : 'item';
    
    $result = $conn->query("SELECT id FROM wishlist WHERE user_id = $user_id AND item_id = $item_id AND item_type = '$type'");
    return $result && $result->num_rows > 0;
}

// ============================================
// ADMIN FUNCTIONS
// ============================================

function get_dashboard_stats($conn) {
    $stats = [];
    
    $result = $conn->query("SELECT COUNT(*) as cnt FROM items WHERE is_active = 1");
    $stats['total_products'] = $result->fetch_row()[0];
    
    $result = $conn->query("SELECT COUNT(*) as cnt FROM items WHERE stock <= min_stock_level AND is_active = 1");
    $stats['low_stock'] = $result->fetch_row()[0];
    
    $result = $conn->query("SELECT COUNT(*) as cnt FROM orders");
    $stats['total_orders'] = $result->fetch_row()[0];
    
    $result = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE status = 'pending'");
    $stats['pending_orders'] = $result->fetch_row()[0];
    
    $result = $conn->query("SELECT COUNT(*) as cnt FROM users WHERE role = 'user'");
    $stats['total_users'] = $result->fetch_row()[0];
    
    $result = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE status NOT IN ('cancelled', 'refunded')");
    $stats['total_revenue'] = $result->fetch_row()[0];
    
    return $stats;
}

function get_all_orders($conn, $status = '', $limit = 50) {
    $sql = "SELECT o.*, u.name as customer_name, u.email as customer_email 
            FROM orders o 
            LEFT JOIN users u ON o.user_id = u.id";
    
    if (!empty($status)) {
        $status = sanitize($conn, $status);
        $sql .= " WHERE o.status = '$status'";
    }
    
    $sql .= " ORDER BY o.created_at DESC LIMIT $limit";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_all_users($conn, $role = '') {
    $sql = "SELECT * FROM users";
    if (!empty($role)) {
        $role = sanitize($conn, $role);
        $sql .= " WHERE role = '$role'";
    }
    $sql .= " ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_all_suppliers($conn) {
    $result = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// ============================================
// SALES REPORTS
// ============================================

function get_sales_report($conn, $start_date = '', $end_date = '') {
    $sql = "SELECT 
            COUNT(*) as total_orders,
            COALESCE(SUM(subtotal), 0) as total_sales,
            COALESCE(AVG(total_amount), 0) as avg_order_value,
            COUNT(DISTINCT user_id) as unique_customers
            FROM orders 
            WHERE status NOT IN ('cancelled', 'refunded')";
    
    if (!empty($start_date)) {
        $start = sanitize($conn, $start_date);
        $sql .= " AND created_at >= '$start'";
    }
    
    if (!empty($end_date)) {
        $end = sanitize($conn, $end_date);
        $sql .= " AND created_at <= '$end'";
    }
    
    $result = $conn->query($sql);
    return $result->fetch_assoc();
}

function get_top_selling_items($conn, $limit = 10, $days = 30) {
    $sql = "SELECT oi.item_name, oi.sku, SUM(oi.quantity) as total_sold, SUM(oi.total_price) as total_revenue
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            WHERE o.status NOT IN ('cancelled', 'refunded')
            AND o.created_at >= DATE_SUB(NOW(), INTERVAL $days DAY)
            GROUP BY oi.item_id
            ORDER BY total_sold DESC
            LIMIT $limit";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function get_sales_by_category($conn, $days = 30) {
    $sql = "SELECT c.category_name, SUM(oi.total_price) as total_revenue
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            JOIN items i ON oi.item_id = i.id
            LEFT JOIN categories c ON i.category_id = c.id
            WHERE o.status NOT IN ('cancelled', 'refunded')
            AND o.created_at >= DATE_SUB(NOW(), INTERVAL $days DAY)
            GROUP BY c.id
            ORDER BY total_revenue DESC";
    
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// ============================================
// IMAGE UPLOAD
// ============================================

function upload_image($file, $upload_dir = '../assets/images/products/') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed'];
    }
    
    $max_size = 2 * 1024 * 1024; // 2MB
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File too large (max 2MB)'];
    }
    
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $new_name = 'prod_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $target = $upload_dir . $new_name;
    
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return ['success' => true, 'filename' => $new_name];
    }
    
    return ['success' => false, 'message' => 'Failed to save file'];
}

// ============================================
// PAGINATION
// ============================================

function get_pagination($conn, $table, $where = '1=1', $per_page = 12, $page = 1) {
    $page = max(1, (int)$page);
    $offset = ($page - 1) * $per_page;
    
    $where = sanitize($conn, $where);
    
    // Get total count
    $result = $conn->query("SELECT COUNT(*) as total FROM $table WHERE $where");
    $total = $result->fetch_row()[0];
    
    // Calculate pagination
    $total_pages = ceil($total / $per_page);
    
    return [
        'total' => $total,
        'per_page' => $per_page,
        'current_page' => $page,
        'total_pages' => $total_pages,
        'offset' => $offset
    ];
}

// ============================================
// NOTIFICATION FUNCTIONS
// ============================================

function set_notification($type, $message) {
    $_SESSION['notification'] = [
        'type' => $type,
        'message' => $message
    ];
}

function show_notification() {
    if (isset($_SESSION['notification'])) {
        $notif = $_SESSION['notification'];
        unset($_SESSION['notification']);

        echo "<div class='alert alert-{$notif['type']} alert-dismissible fade show' role='alert'>
                {$notif['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    }
}

// ============================================
// ACTIVITY LOGGING FUNCTIONS
// ============================================

function log_activity($conn, $action, $details = null, $user_id = null) {
    if ($user_id === null && isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    }

    $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;

    $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $action, $details, $ip_address);
    return $stmt->execute();
}
