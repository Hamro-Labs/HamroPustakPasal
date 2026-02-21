<?php
/**
 * Toggle Notification Read Status API
 * Marks a notification as read or unread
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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : 'read'; // read or unread

if ($id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid notification ID'
    ]);
    exit;
}

try {
    if ($action === 'read') {
        // Mark as read
        $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
    } else {
        // Mark as unread
        $stmt = $conn->prepare("UPDATE notifications SET is_read = 0 WHERE id = ?");
    }

    $stmt->bind_param("i", $id);
    $success = $stmt->execute();

    if ($success) {
        echo json_encode([
            'success' => true,
            'message' => 'Notification status updated',
            'action' => $action
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update notification'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>