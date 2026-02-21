<?php
// send_whatsapp.php - Handle WhatsApp message sending and trigger full system
require_once 'includes/auth.php'; // this handles session_start()
require_once 'includes/db.php'; // Ensure db conn

if (!isset($_GET['number']) || !isset($_GET['message'])) {
    header("Location: index.php");
    exit;
}

$number = $_GET['number'];
$message = $_GET['message'];

// Capture optional product details
$product_id = isset($_GET['pid']) ? (int)$_GET['pid'] : null;
$product_type = isset($_GET['ptype']) ? $_GET['ptype'] : 'item';
$product_title = isset($_GET['pname']) ? $_GET['pname'] : null;
$product_price = isset($_GET['pprice']) ? (float)$_GET['pprice'] : null;
$product_image = isset($_GET['pimage']) ? $_GET['pimage'] : null;

// Clean sender number (this is actually the DESTINATION number in this context, 
// strictly speaking, but we'll use a placeholder for the actual sender since we don't know it)
$sender = 'Guest User'; 

if (is_logged_in()) {
    $user_name = get_current_user_name();
    // Try to get phone from session or DB if needed. 
    // auth.php doesn't explicitly store phone in session, let's checking login_user function...
    // It stores: user_id, user_name, user_email, user_role.
    
    // Let's fetch the user details to get the phone number if possible
    $user_id = get_current_user_id();
    $user_details = get_user_by_id($conn, $user_id);
    
    if ($user_details && !empty($user_details['phone'])) {
        $sender = $user_name . ' (' . $user_details['phone'] . ')';
    } else {
        $sender = $user_name . ' (Logged In)';
    }
} 

// Trigger full WhatsApp system (Store in DB)
$stmt = $conn->prepare("INSERT INTO whatsapp_messages 
    (sender_number, message, product_id, product_type, product_title, product_price, product_image, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");

$stmt->bind_param("ssisdds", $sender, $message, $product_id, $product_type, $product_title, $product_price, $product_image);
$stmt->execute();

// N. Notification System
$new_msg_id = $conn->insert_id;
try {
    // 1. Database Notification
    $n_type = 'whatsapp';
    $n_msg = "New WhatsApp Order via " . ($product_title ?? 'Product') . " from " . $sender;
    $n_link = "whatsapp_messages.php?id=" . $new_msg_id;
    
    $n_stmt = $conn->prepare("INSERT INTO admin_notifications (type, message, link, created_at) VALUES (?, ?, ?, NOW())");
    $n_stmt->bind_param("sss", $n_type, $n_msg, $n_link);
    $n_stmt->execute();

    // 2. Push/System Notification
    require_once 'includes/push_helper.php';
    send_system_notification($n_msg, $n_link);

} catch (Exception $e) {
    // Silently fail notifications to not disrupt user flow
    error_log("Notification Error: " . $e->getMessage());
}

// Log the outgoing message
$log_file = 'logs/whatsapp_outgoing.log';
$log_entry = date('Y-m-d H:i:s') . " - Clicked by User - Product: $product_title - Message: $message" . PHP_EOL;
file_put_contents($log_file, $log_entry, FILE_APPEND);

// Redirect to WhatsApp
$whatsapp_url = "https://wa.me/$number?text=" . urlencode($message);
header("Location: $whatsapp_url");
exit;
?>