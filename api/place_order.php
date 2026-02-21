<?php
/**
 * API: Place Order
 * Handles the final step of checkout
 */

header('Content-Type: application/json');

require_once '../includes/db.php';
require_once '../includes/auth.php';

// Check if user is logged in
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to place an order.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

try {
    $user_id = get_current_user_id();
    
    // Get form data
    $name = sanitize($conn, $_POST['name'] ?? '');
    $phone = sanitize($conn, $_POST['phone'] ?? '');
    $address = sanitize($conn, $_POST['address'] ?? '');
    $notes = sanitize($conn, $_POST['notes'] ?? '');
    $payment_method = sanitize($conn, $_POST['payment_method'] ?? 'cash');
    
    // Get cart data from hidden input (populated by JS)
    $cart_data_json = $_POST['cart_data'] ?? '[]';
    $cart_items = json_decode($cart_data_json, true);
    
    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Your cart is empty.']);
        exit;
    }

    // Prepare shipping info for create_order function
    $shipping_info = [
        'name' => $name,
        'phone' => $phone,
        'address' => $address,
        'notes' => $notes,
        'payment_method' => $payment_method,
        'shipping_cost' => 0 // As per checkout page display
    ];

    // Calculate total and prepare items for the create_order function format
    // Note: create_order in db.php expects $cart_items as an array of items
    // and a $total. It also calls update_stock.
    
    $total = 0;
    $processed_items = [];
    
    foreach ($cart_items as $item) {
        $item_total = $item['price'] * $item['quantity'];
        $total += $item_total;
        
        // Ensure keys match what create_order expects
        // Looking at db.php's create_order function:
        // it expects: item_id, item_name, sku, quantity, price, discount_price
        
        // We need to fetch details from DB to be safe and get SKU
        $table = ($item['type'] === 'book') ? 'books' : 'items';
        $id = (int)$item['id'];
        
        if ($item['type'] === 'book') {
            $db_item = $conn->query("SELECT title as item_name, 'BOOK-' as sku, price, discount_price FROM books WHERE id = $id")->fetch_assoc();
            // Books might not have 'sku' column in some schemas, adding a fallback
            $sku = 'BOOK-' . str_pad($id, 5, '0', STR_PAD_LEFT);
        } else {
            $db_item = $conn->query("SELECT item_name, sku, price, discount_price FROM items WHERE id = $id")->fetch_assoc();
            $sku = $db_item['sku'] ?? 'ITEM-' . str_pad($id, 5, '0', STR_PAD_LEFT);
        }
        
        if (!$db_item) continue;

        $processed_items[] = [
            'item_id' => $id,
            'item_type' => $item['type'], // Added type
            'item_name' => $db_item['item_name'],
            'sku' => $sku,
            'quantity' => (int)$item['quantity'],
            'price' => $db_item['price'],
            'discount_price' => $db_item['discount_price']
        ];
    }

    // Call the database function to create the order
    // create_order($conn, $user_id, $cart_items, $total, $shipping_info = [])
    $order_id = create_order($conn, $user_id, $processed_items, $total, $shipping_info);

    if ($order_id) {
        // Get order number for the response
        $order = $conn->query("SELECT order_number FROM orders WHERE id = $order_id")->fetch_assoc();
        
        echo json_encode([
            'success' => true,
            'order_id' => $order_id,
            'order_number' => $order['order_number'],
            'message' => 'Order placed successfully!'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create order. Please try again.']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
