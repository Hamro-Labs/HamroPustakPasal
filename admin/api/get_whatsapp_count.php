<?php
/**
 * Get WhatsApp Messages Count API
 * Returns count of unread WhatsApp messages
 */

require_once '../../includes/db.php';
require_once '../../includes/auth.php';

// Check admin access
if (!is_logged_in() || !is_admin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

try {
    // Check if whatsapp_messages table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'whatsapp_messages'");
    if ($table_check->num_rows === 0) {
        echo json_encode([
            'success' => true,
            'count' => 0
        ]);
        exit;
    }

    // Get count of unread messages
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM whatsapp_messages WHERE status = 'unread'");
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['count'];

    echo json_encode([
        'success' => true,
        'count' => (int)$count
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>