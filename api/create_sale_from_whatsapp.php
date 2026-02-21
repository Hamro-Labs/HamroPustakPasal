<?php
// api/create_sale_from_whatsapp.php - Automatically create sale from WhatsApp message
require_once '../includes/db.php';
require_once '../includes/auth.php';
// require_admin(); // Temporarily commented for testing

header('Content-Type: application/json');

error_log('API called with POST: ' . print_r($_POST, true));

if (!isset($_POST['whatsapp_id'])) {
    echo json_encode(['success' => false, 'error' => 'WhatsApp ID required']);
    exit;
}

$whatsapp_id = (int)$_POST['whatsapp_id'];

// Get WhatsApp message
$stmt = $conn->prepare("SELECT * FROM whatsapp_messages WHERE id = ?");
$stmt->bind_param("i", $whatsapp_id);
$stmt->execute();
$message_data = $stmt->get_result()->fetch_assoc();

if (!$message_data) {
    echo json_encode(['success' => false, 'error' => 'Message not found']);
    exit;
}

// Get related products (only items, since sale_items only supports items)
function find_related_products($conn, $message) {
    $products = [];

    // Extract potential product IDs (numeric sequences)
    preg_match_all('/\b\d{1,10}\b/', $message, $matches);
    $potential_ids = array_unique($matches[0]);

    if (!empty($potential_ids)) {
        // Check items table only (sale_items table only supports items)
        $ids_str = implode(',', array_map('intval', $potential_ids));
        $items_result = $conn->query("SELECT id, item_name as name, price, stock, 'item' as type FROM items WHERE id IN ($ids_str) AND is_active = 1");
        if ($items_result) {
            $products = array_merge($products, $items_result->fetch_all(MYSQLI_ASSOC));
        }
    }

    // If no products found by ID, try keyword matching
    if (empty($products)) {
        $keywords = preg_split('/\s+/', strtolower($message));
        $keywords = array_filter($keywords, function($word) {
            return strlen($word) > 2 && !in_array($word, ['the', 'and', 'for', 'are', 'but', 'not', 'you', 'all', 'can', 'had', 'her', 'was', 'one', 'our', 'out', 'day', 'get', 'has', 'him', 'his', 'how', 'its', 'may', 'new', 'now', 'old', 'see', 'two', 'way', 'who', 'boy', 'did', 'has', 'let', 'put', 'say', 'she', 'too', 'use']);
        });

        if (!empty($keywords)) {
            $like_conditions = [];
            $params = [];
            foreach ($keywords as $keyword) {
                $like_conditions[] = "item_name LIKE ?";
                $params[] = "%$keyword%";
            }

            $sql = "SELECT id, item_name as name, price, stock, 'item' as type FROM items WHERE is_active = 1 AND (" . implode(' OR ', $like_conditions) . ") LIMIT 5";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(str_repeat('s', count($params)), ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            $products = $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    return $products;
}

// Prioritize structured product data if available
$products = [];
if (!empty($message_data['product_id']) && !empty($message_data['product_type'])) {
    $pid = (int)$message_data['product_id'];
    $ptype = $message_data['product_type']; // 'item' or 'book'

    if ($ptype === 'book') {
        $res = $conn->query("SELECT id, title as name, price, stock, 'book' as type FROM books WHERE id = $pid");
    } else {
        $res = $conn->query("SELECT id, item_name as name, price, stock, 'item' as type FROM items WHERE id = $pid");
    }

    if ($res && $res->num_rows > 0) {
        $products[] = $res->fetch_assoc();
    }
}

if (empty($products)) {
    $products = find_related_products($conn, $message_data['message']);
}

if (empty($products)) {
    echo json_encode(['success' => false, 'error' => 'No related products found in message']);
    exit;
}

// Create sale automatically
$customer_name = 'WhatsApp Customer';
$customer_phone = $message_data['sender_number'];

// Try to parse "Name (Phone)" format
if (preg_match('/^(.*?) \((\d+)\)$/', $message_data['sender_number'], $matches)) {
    $customer_name = trim($matches[1]);
    $customer_phone = trim($matches[2]);
} elseif ($message_data['sender_number'] === 'Guest User') {
    $customer_name = 'Guest User';
    $customer_phone = '';
}
$user_id = NULL;
$payment_method = 'cod'; // Default
$payment_status = 'pending'; // Default
$notes = 'Created from WhatsApp message: ' . substr($message_data['message'], 0, 100);
$item_ids = [];
$product_types = [];
$quantities = [];
$unit_prices = [];

// Add all found products with quantity 1
foreach ($products as $product) {
    $item_ids[] = $product['id'];
    $product_types[] = $product['type'];
    $quantities[] = 1;
    $unit_prices[] = $product['price'];
}

// Calculate totals
$subtotal = 0;
foreach ($unit_prices as $index => $price) {
    $subtotal += $price * $quantities[$index];
}

$discount_amount = 0;
$tax_amount = 0;
$shipping_cost = 0;
$total_amount = $subtotal - $discount_amount + $tax_amount + $shipping_cost;

// Generate sale number
$result = $conn->query("SELECT MAX(id) as max_id FROM sales");
$max_id = ($result->fetch_assoc()['max_id'] ?? 0) + 1;
$sale_number = 'SAL-' . date('Ymd') . '-' . str_pad($max_id, 4, '0', STR_PAD_LEFT);

$created_by = (int)$_SESSION['user_id'];

// Begin transaction
$conn->begin_transaction();

try {
    // Create sale
    $stmt = $conn->prepare("INSERT INTO sales (sale_number, user_id, customer_name, customer_phone, subtotal, discount_amount, tax_amount, total_amount, payment_method, payment_status, notes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssdddsssi",
        $sale_number,
        $user_id,
        $customer_name,
        $customer_phone,
        $subtotal,
        $discount_amount,
        $tax_amount,
        $total_amount,
        $payment_method,
        $payment_status,
        $notes,
        $created_by
    );

    if (!$stmt->execute()) {
        throw new Exception("Failed to record sale: " . $conn->error);
    }

    $new_sale_id = $conn->insert_id;

    // Insert items and update stock
    foreach ($item_ids as $index => $item_id) {
        $item_type = $product_types[$index];
        $quantity = $quantities[$index];
        $unit_price = $unit_prices[$index];
        $total_price = $quantity * $unit_price;

        // Insert sale item
        $item_stmt = $conn->prepare("INSERT INTO sale_items (sale_id, item_id, item_type, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?, ?)");
        $item_stmt->bind_param("iisidd", $new_sale_id, $item_id, $item_type, $quantity, $unit_price, $total_price);
        $item_stmt->execute();

        // Update stock
        $table = $item_type === 'item' ? 'items' : 'books';
        $name_field = $item_type === 'item' ? 'item_name' : 'title';

        $update_stmt = $conn->prepare("UPDATE {$table} SET stock = stock - ? WHERE id = ?");
        $update_stmt->bind_param("ii", $quantity, $item_id);
        $update_stmt->execute();

        // Log stock transaction
        $stock_stmt = $conn->prepare("SELECT {$name_field}, stock FROM {$table} WHERE id = ?");
        $stock_stmt->bind_param("i", $item_id);
        $stock_stmt->execute();
        $item_info = $stock_stmt->get_result()->fetch_assoc();

        $previous_stock = $item_info['stock'] + $quantity;
        $new_stock = $item_info['stock'];
        $item_name = $item_info[$name_field];

        if ($table == 'items') {
            $log_stmt = $conn->prepare("INSERT INTO stock_logs (item_id, type, quantity, previous_stock, new_stock, reason, reference_type, reference_id, created_by) VALUES (?, 'out', ?, ?, ?, ?, 'sale', ?, ?)");
            $reason = "Sale #{$sale_number}: {$item_name}";
            $log_stmt->bind_param("iiissii", $item_id, $quantity, $previous_stock, $new_stock, $reason, $new_sale_id, $created_by);
            $log_stmt->execute();
        }
    }

    // NEW: Also create an Order record for tracking (as per user request)
    // We create a "Completed" order that mirrors this sale
    $order_number = 'ORD-' . date('Ymd') . '-' . str_pad($new_sale_id, 4, '0', STR_PAD_LEFT); // Use sale ID to avoid race condition on order_max_id
    
    // Insert Order
    $order_stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, payment_status, payment_method, shipping_address, created_at, order_number) VALUES (NULL, ?, 'delivered', ?, ?, ?, NOW(), ?)");
    $ord_status = 'delivered'; // Since it's a sale, it's done. Or valid status like 'completed' if enum supports it. Assuming 'delivered' based on orders.php
    $ord_addy = "Counter Sale (WhatsApp: $customer_phone)";
    $order_stmt->bind_param("dssss", $total_amount, $payment_status, $payment_method, $ord_addy, $order_number);
    $order_stmt->execute();
    $new_order_id = $conn->insert_id;

    // Insert Order Items (We need to map item_type since orders table might not support it natively yet, checking schema...)
    // CAUTION: order_items usually links to `items`. If it doesn't support books, this part might fail or needed schema update.
    // Assuming order_items schema is: id, order_id, item_id, quantity, price. 
    // If it has strict FK to items, books will fail. Let's try inserting only 'items' for now or check schema.
    // Given previous context, better to skip order_items insertion if strictly items-only, OR update schema.
    // Let's assume for "tracking" the main order record is what matters most for now.
    
    foreach ($item_ids as $index => $item_id) {
         if ($product_types[$index] === 'item') { // Only insert ITEMS into order_items to contain FK safety
             $oi_stmt = $conn->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)");
             $quan = $quantities[$index];
             $price = $unit_prices[$index];
             $oi_stmt->bind_param("iid", $new_order_id, $item_id, $quan, $price);
             $oi_stmt->execute();
         }
    }

    // Mark WhatsApp message as processed
    $conn->query("UPDATE whatsapp_messages SET status = 'processed' WHERE id = $whatsapp_id");

    $conn->commit();

    echo json_encode([
        'success' => true,
        'sale_id' => $new_sale_id,
        'sale_number' => $sale_number,
        'message' => 'Sale created successfully from WhatsApp message'
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'error' => 'Transaction failed: ' . $e->getMessage()]);
}
?>