<?php
// api/whatsapp_receive.php - Receive WhatsApp messages via API
require_once '../includes/db.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Authenticate Request
if (!defined('WHATSAPP_API_TOKEN')) {
     require_once '../includes/config.php';
}

$headers = getallheaders();
$auth_token = $headers['X-Api-Token'] ?? $_GET['token'] ?? '';

if ($auth_token !== WHATSAPP_API_TOKEN) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON input']);
    exit;
}

// Validate required fields
if (!isset($input['sender_number']) || !isset($input['message'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields: sender_number, message']);
    exit;
}

$sender_number = sanitize($conn, $input['sender_number']);
$message = sanitize($conn, $input['message']);

// Insert into database
$stmt = $conn->prepare("INSERT INTO whatsapp_messages (sender_number, message) VALUES (?, ?)");
$stmt->bind_param("ss", $sender_number, $message);

if ($stmt->execute()) {
    $new_msg_id = $conn->insert_id;
    
    // Notification System
    try {
        $n_type = 'whatsapp';
        $n_msg = "New WhatsApp Message from $sender_number";
        $n_link = "whatsapp_messages.php?id=" . $new_msg_id;
        
        $n_stmt = $conn->prepare("INSERT INTO admin_notifications (type, message, link, created_at) VALUES (?, ?, ?, NOW())");
        $n_stmt->bind_param("sss", $n_type, $n_msg, $n_link);
        $n_stmt->execute();
        
        require_once '../includes/push_helper.php';
        send_system_notification($n_msg, $n_link);
    } catch (Exception $e) { error_log($e->getMessage()); }

    echo json_encode([
        'success' => true,
        'message_id' => $new_msg_id,
        'message' => 'Message received successfully'
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save message']);
}
?>