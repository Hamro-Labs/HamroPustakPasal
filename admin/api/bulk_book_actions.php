<?php
/**
 * Bulk Book Actions API
 * Handles bulk operations: activate, deactivate, delete
 */

require_once '../../includes/db.php';
require_once '../../includes/auth.php';

header('Content-Type: application/json');

// Check admin access
if (!is_logged_in() || !is_admin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// CSRF validation
if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'CSRF validation failed']);
    exit;
}

// Get parameters
$action = $_POST['action'] ?? '';
$ids_string = $_POST['ids'] ?? '';

if (!$action || !$ids_string) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

// Parse IDs
$ids = array_map('intval', explode(',', $ids_string));
$ids = array_filter($ids, function($id) { return $id > 0; });

if (empty($ids)) {
    echo json_encode(['success' => false, 'message' => 'No valid IDs provided']);
    exit;
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));
$count = 0;

try {
    switch ($action) {
        case 'activate':
            $stmt = $conn->prepare("UPDATE books SET is_active = 1, updated_at = NOW() WHERE id IN ($placeholders)");
            $types = str_repeat('i', count($ids));
            $stmt->bind_param($types, ...$ids);
            
            if ($stmt->execute()) {
                $count = $stmt->affected_rows;
                
                // Log action
                $admin_id = $_SESSION['user_id'] ?? 0;
                $details = json_encode(['action' => 'bulk_activate', 'ids' => $ids, 'count' => $count]);
                $log_stmt = $conn->prepare("INSERT INTO activity_log (user_id, action, table_name, details) VALUES (?, 'bulk_activate', 'books', ?)");
                $log_stmt->bind_param("is", $admin_id, $details);
                $log_stmt->execute();
                
                echo json_encode([
                    'success' => true,
                    'message' => "$count books activated successfully",
                    'count' => $count
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Activation failed']);
            }
            break;
            
        case 'deactivate':
            $stmt = $conn->prepare("UPDATE books SET is_active = 0, updated_at = NOW() WHERE id IN ($placeholders)");
            $types = str_repeat('i', count($ids));
            $stmt->bind_param($types, ...$ids);
            
            if ($stmt->execute()) {
                $count = $stmt->affected_rows;
                
                // Log action
                $admin_id = $_SESSION['user_id'] ?? 0;
                $details = json_encode(['action' => 'bulk_deactivate', 'ids' => $ids, 'count' => $count]);
                $log_stmt = $conn->prepare("INSERT INTO activity_log (user_id, action, table_name, details) VALUES (?, 'bulk_deactivate', 'books', ?)");
                $log_stmt->bind_param("is", $admin_id, $details);
                $log_stmt->execute();
                
                echo json_encode([
                    'success' => true,
                    'message' => "$count books deactivated successfully",
                    'count' => $count
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Deactivation failed']);
            }
            break;
            
        case 'delete':
            // Soft delete (set deleted_at timestamp)
            $stmt = $conn->prepare("UPDATE books SET deleted_at = NOW(), updated_at = NOW() WHERE id IN ($placeholders)");
            $types = str_repeat('i', count($ids));
            $stmt->bind_param($types, ...$ids);
            
            if ($stmt->execute()) {
                $count = $stmt->affected_rows;
                
                // Log action
                $admin_id = $_SESSION['user_id'] ?? 0;
                $details = json_encode(['action' => 'bulk_delete', 'ids' => $ids, 'count' => $count]);
                $log_stmt = $conn->prepare("INSERT INTO activity_log (user_id, action, table_name, details) VALUES (?, 'bulk_delete', 'books', ?)");
                $log_stmt->bind_param("is", $admin_id, $details);
                $log_stmt->execute();
                
                echo json_encode([
                    'success' => true,
                    'message' => "$count books deleted successfully",
                    'count' => $count
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Delete failed']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
    
} catch (Exception $e) {
    error_log("Bulk action error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
