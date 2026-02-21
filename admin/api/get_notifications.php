<?php
/**
 * Get Admin Notifications API
 * Returns notifications for the admin panel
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

$count_only = isset($_GET['count_only']) ? true : false;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

try {
    if ($count_only) {
        // Return only count
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE is_read = 0");
        $stmt->execute();
        $result = $stmt->get_result();
        $count = $result->fetch_assoc()['count'];

        echo json_encode([
            'success' => true,
            'count' => (int)$count
        ]);
    } else {
        // Return notifications list
        $stmt = $conn->prepare("
            SELECT id, title, message, type, is_read, created_at
            FROM notifications
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $notifications = [];
        while ($row = $result->fetch_assoc()) {
            $notifications[] = [
                'id' => (int)$row['id'],
                'title' => htmlspecialchars($row['title']),
                'message' => htmlspecialchars($row['message']),
                'type' => $row['type'],
                'is_read' => (bool)$row['is_read'],
                'created_at' => $row['created_at']
            ];
        }

        // Get total unread count
        $count_stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE is_read = 0");
        $count_stmt->execute();
        $count_result = $count_stmt->get_result();
        $unread_count = $count_result->fetch_assoc()['count'];

        echo json_encode([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => (int)$unread_count,
            'total_count' => count($notifications)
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
