<?php
// api/create_order_from_whatsapp.php
// Re-created after full database schema analysis
// Handles text search, ID matching, optional explicit product selection, 
// stock deduction (handling items vs books), and strict JSON output.

ob_start(); // Buffer output to prevent whitespace corruption
ini_set('display_errors', 0); // Suppress HTML errors
error_reporting(E_ALL); 

require_once '../includes/db.php';
require_once '../includes/auth.php';

// Helper for strict JSON response
function send_response($success, $data_or_message) {
    ob_end_clean(); // Clean buffer
    header('Content-Type: application/json');
    $response = ['success' => $success];
    if ($success) {
        // Merge data array
        if (is_array($data_or_message)) {
            $response = array_merge($response, $data_or_message);
        } else {
            $response['message'] = $data_or_message;
        }
    } else {
        $response['error'] = is_array($data_or_message) ? json_encode($data_or_message) : $data_or_message;
    }
    echo json_encode($response);
    exit;
}

// Validation
if (!isset($_POST['whatsapp_id'])) {
    send_response(false, 'WhatsApp ID is required.');
}

try {
    $whatsapp_id = (int)$_POST['whatsapp_id'];
    $explicit_pid = isset($_POST['product_id']) ? (int)$_POST['product_id'] : null;
    $explicit_type = isset($_POST['product_type']) ? $_POST['product_type'] : null; // 'item' or 'book'

    // 1. Fetch Message
    $stmt = $conn->prepare("SELECT * FROM whatsapp_messages WHERE id = ?");
    $stmt->bind_param("i", $whatsapp_id);
    $stmt->execute();
    $msg_res = $stmt->get_result();
    
    if ($msg_res->num_rows === 0) {
        send_response(false, 'WhatsApp message not found.');
    }
    
    $message_data = $msg_res->fetch_assoc();
    $message_text = $message_data['message'];
    $sender_number = $message_data['sender_number'];

    // 2. Identify Products
    $products_found = [];

    // Strategy A: Explicit Product (passed via AJAX from Admin UI)
    if ($explicit_pid && $explicit_type) {
        if ($explicit_type === 'book') {
            // Note: books table has NO sku.
            $q = $conn->prepare("SELECT id, title as name, price, stock, 'book' as type, NULL as sku FROM books WHERE id = ? AND is_active = 1");
        } else {
            // items table has sku.
            $q = $conn->prepare("SELECT id, item_name as name, price, stock, 'item' as type, sku FROM items WHERE id = ? AND is_active = 1");
        }
        $q->bind_param("i", $explicit_pid);
        $q->execute();
        $res = $q->get_result();
        if ($row = $res->fetch_assoc()) {
            $products_found[] = $row;
        }
    }

    // Strategy B: Pre-linked Product (from table column if set)
    if (empty($products_found) && !empty($message_data['product_id']) && !empty($message_data['product_type'])) {
        $pid = (int)$message_data['product_id'];
        $ptype = $message_data['product_type'];
        
        if ($ptype === 'book') {
            $q = $conn->query("SELECT id, title as name, price, stock, 'book' as type, NULL as sku FROM books WHERE id = $pid");
        } else {
            $q = $conn->query("SELECT id, item_name as name, price, stock, 'item' as type, sku FROM items WHERE id = $pid");
        }
        if ($q && $q->num_rows > 0) {
            $products_found[] = $q->fetch_assoc();
        }
    }

    // Strategy C: Context Search (ID or Keywords in message)
    if (empty($products_found)) {
        // C1. Search for Numeric IDs in text
        preg_match_all('/\b\d{1,10}\b/', $message_text, $matches);
        $potential_ids = array_unique($matches[0]);
        
        if (!empty($potential_ids)) {
            $ids_str = implode(',', array_map('intval', $potential_ids));
            
            // Check Items
            $ires = $conn->query("SELECT id, item_name as name, price, stock, 'item' as type, sku FROM items WHERE id IN ($ids_str) AND is_active = 1");
            if ($ires) {
                while($row = $ires->fetch_assoc()) $products_found[] = $row;
            }
            
            // Check Books
            $bres = $conn->query("SELECT id, title as name, price, stock, 'book' as type, NULL as sku FROM books WHERE id IN ($ids_str) AND is_active = 1");
            if ($bres) {
                while($row = $bres->fetch_assoc()) $products_found[] = $row;
            }
        }

        // C2. Keyword Search (if still empty)
        if (empty($products_found)) {
            // Remove common words
            $stopwords = ['hello', 'hi', 'interested', 'purchasing', 'purchase', 'buy', 'price', 'details', 'please', 'confirm', 'availability', 'the', 'and', 'for', 'product', 'category', 'item', 'book'];
            $words = preg_split('/\s+/', strtolower($message_text));
            $keywords = array_filter($words, function($w) use ($stopwords) {
                return strlen($w) > 3 && !in_array($w, $stopwords);
            });
            
            // Take top 3 meaningful keywords
            $keywords = array_slice($keywords, 0, 3);
            
            if (!empty($keywords)) {
                 $conditions_items = [];
                 $conditions_books = [];
                 foreach ($keywords as $k) {
                     $ek = $conn->real_escape_string($k);
                     $conditions_items[] = "item_name LIKE '%$ek%'";
                     $conditions_books[] = "title LIKE '%$ek%'";
                 }
                 
                 // Items Search
                 $sql_i = "SELECT id, item_name as name, price, stock, 'item' as type, sku FROM items WHERE is_active = 1 AND (" . implode(' OR ', $conditions_items) . ") LIMIT 1";
                 $res_i = $conn->query($sql_i);
                 if ($res_i && $res_i->num_rows > 0) {
                     $products_found[] = $res_i->fetch_assoc();
                 }

                 // Books Search (if no item found)
                 if (empty($products_found)) {
                     $sql_b = "SELECT id, title as name, price, stock, 'book' as type, NULL as sku FROM books WHERE is_active = 1 AND (" . implode(' OR ', $conditions_books) . ") LIMIT 1";
                     $res_b = $conn->query($sql_b);
                     if ($res_b && $res_b->num_rows > 0) {
                         $products_found[] = $res_b->fetch_assoc();
                     }
                 }
            }
        }
    }

    if (empty($products_found)) {
        send_response(false, "Could not identify any product in the message. Please link a product manually or ensure the message contains product details.");
    }

    // 3. Prepare Order Headers
    // Try to find user by phone
    $user_id = NULL; // Default guest
    
    // Parse pure phone number for matching
    // Extract last 10 digits as a robust guess if complex format
    $clean_phone = preg_replace('/[^0-9]/', '', $sender_number);
    if (strlen($clean_phone) > 6) {
        $search_phone = substr($clean_phone, -10); // Check last 10 digits
        $u_check = $conn->query("SELECT id FROM users WHERE phone LIKE '%$search_phone%' OR phone_number LIKE '%$search_phone%' LIMIT 1");
        if ($u_check && $u_check->num_rows > 0) {
            $user_id = $u_check->fetch_assoc()['id'];
        }
    }

    // Shipping Info
    $shipping_name = "WhatsApp Guest";
    $shipping_phone = $sender_number;
    $shipping_address = "WhatsApp Address";
    
    // Attempt to parse "Name (Phone)" format if present
    if (preg_match('/^(.*?) \((\d+)\)$/', $sender_number, $matches)) {
        $shipping_name = trim($matches[1]);
        $shipping_phone = trim($matches[2]);
    }

    // Attempt to fetch address if user exists
    if ($user_id) {
         $addr_res = $conn->query("SELECT address, name, phone FROM users WHERE id = $user_id");
         if ($addr_res && $addr_res->num_rows > 0) {
             $u_data = $addr_res->fetch_assoc();
             if (!empty($u_data['address'])) {
                 $shipping_address = $u_data['address'];
             }
             // Optional: refine name if Guest
             if ($shipping_name === 'WhatsApp Guest' || $shipping_name === 'Guest User') {
                 $shipping_name = $u_data['name'];
             }
         }
    }

    $subtotal = 0;
    foreach ($products_found as $p) $subtotal += $p['price'];
    
    $total_amount = $subtotal; // Shipping cost 0 for now
    $order_notes = "Auto-created from WhatsApp ID: $whatsapp_id";
    
    // Generate Order Number
    $row = $conn->query("SELECT MAX(id) as max_id FROM orders")->fetch_assoc();
    $next_id = ($row['max_id'] ?? 0) + 1;
    $order_number = 'ORD-WA-' . date('Ymd') . '-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);

    // 4. Transaction EXECUTION
    $conn->begin_transaction();

    // Insert Order
    $stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, subtotal, shipping_cost, total_amount, shipping_name, shipping_phone, shipping_address, payment_method, payment_status, status, delivery_notes, created_at) VALUES (?, ?, ?, 0, ?, ?, ?, ?, 'cod', 'pending', 'pending', ?, NOW())");
    $stmt->bind_param("siddssss", $order_number, $user_id, $subtotal, $total_amount, $shipping_name, $shipping_phone, $shipping_address, $order_notes);
    
    if (!$stmt->execute()) {
        throw new Exception("Order insertion failed: " . $stmt->error);
    }
    $order_id = $conn->insert_id;

    // Insert Items & Update Stock
    $user_id_for_log = $_SESSION['user_id'] ?? 0;
    
    foreach ($products_found as $p) {
        $p_id = $p['id'];
        $p_type = $p['type'];
        $p_name = $p['name'];
        $p_price = $p['price'];
        // Generate SKU for books if null
        $p_sku = $p['sku'] ?? strtoupper(substr($p_type, 0, 1)) . $p_id . '-' . date('ymd');
        $qty = 1;
        $p_total = $p_price * $qty;

        // Insert Order Item
        $istmt = $conn->prepare("INSERT INTO order_items (order_id, item_id, item_type, item_name, sku, quantity, unit_price, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $istmt->bind_param("iisssidd", $order_id, $p_id, $p_type, $p_name, $p_sku, $qty, $p_price, $p_total);
        if (!$istmt->execute()) {
            throw new Exception("Item insertion failed: " . $istmt->error);
        }

        // Deduct Stock
        $table = ($p_type === 'book') ? 'books' : 'items';
        
        // Get current stock before update for logging
        $stock_res = $conn->query("SELECT stock FROM $table WHERE id = $p_id");
        $item_info = $stock_res->fetch_assoc();
        $previous_stock = $item_info['stock'] ?? 0;
        
        $conn->query("UPDATE $table SET stock = stock - $qty WHERE id = $p_id");
        $new_stock = $previous_stock - $qty;

        // Log Stock (ONLY for items, as stock_logs table has FK to items table)
        if ($p_type === 'item') {
            $lstmt = $conn->prepare("INSERT INTO stock_logs (item_id, type, quantity, previous_stock, new_stock, reason, created_by) VALUES (?, 'out', ?, ?, ?, ?, ?)");
            $reason = "Order #$order_number";
            $lstmt->bind_param("iiiisi", $p_id, $qty, $previous_stock, $new_stock, $reason, $user_id_for_log);
            $lstmt->execute();
        }
    }

    // Update Message Status
    $conn->query("UPDATE whatsapp_messages SET status = 'processed' WHERE id = $whatsapp_id");

    $conn->commit();
    send_response(true, [
        'order_id' => $order_id,
        'order_number' => $order_number,
        'message' => 'Order created successfully!'
    ]);

} catch (Exception $e) {
    if ($conn) $conn->rollback();
    send_response(false, $e->getMessage());
}
?>