<?php
// api/send_whatsapp.php - Send WhatsApp Message API
header('Content-Type: application/json');
require_once '../includes/db.php';

$message = trim($_POST['message'] ?? $_GET['message'] ?? '');
$recipient = trim($_POST['recipient'] ?? $_GET['recipient'] ?? '');

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Message is required']);
    exit;
}

if (empty($recipient)) {
    // Use stored WhatsApp number
    $recipient = get_setting($conn, 'whatsapp_number');
    if (empty($recipient)) {
        echo json_encode(['success' => false, 'message' => 'No WhatsApp number configured']);
        exit;
    }
}

// Clean the number (remove spaces, ensure + prefix)
$recipient = preg_replace('/\s+/', '', $recipient);
if (!str_starts_with($recipient, '+')) {
    $recipient = '+' . $recipient;
}

// For now, since we don't have WhatsApp Business API, we'll log the message
// In production, integrate with WhatsApp Business API or a gateway service

$log_data = [
    'timestamp' => date('Y-m-d H:i:s'),
    'recipient' => $recipient,
    'message' => $message,
    'method' => 'api'
];

// Log to file
$log_file = '../logs/whatsapp_sent.log';
$log_entry = json_encode($log_data) . PHP_EOL;
file_put_contents($log_file, $log_entry, FILE_APPEND);

// For demonstration, we'll simulate success
// In real implementation, use WhatsApp API
echo json_encode([
    'success' => true,
    'message' => 'Message queued for sending',
    'recipient' => $recipient,
    'note' => 'This is a demo. Integrate with WhatsApp Business API for actual sending.'
]);

// Optional: Store in database for tracking
$stmt = $conn->prepare("INSERT INTO whatsapp_messages (sender_number, message, status, created_at) VALUES (?, ?, 'sent', NOW())");
$sender = 'System'; // Or admin user
$stmt->bind_param("ss", $sender, $message);
$stmt->execute();
?>