<?php
/**
 * Inline Field Update API
 * Handles quick inline edits for tables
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
$id = (int)($_POST['id'] ?? 0);
$field = $_POST['field'] ?? '';
$value = $_POST['value'] ?? '';
$table = $_POST['table'] ?? 'books';

if (!$id || !$field) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit;
}

// Whitelist of allowed tables and fields for security
$allowedUpdates = [
    'books' => ['stock', 'price', 'priority', 'discount'],
    'items' => ['stock', 'price', 'discount'],
    'users' => ['status']
];

if (!isset($allowedUpdates[$table]) || !in_array($field, $allowedUpdates[$table])) {
    echo json_encode(['success' => false, 'message' => 'Update not allowed']);
    exit;
}

// Sanitize field name (prevent SQL injection)
$allowedFields = $allowedUpdates[$table];
if (!in_array($field, $allowedFields)) {
    echo json_encode(['success' => false, 'message' => 'Invalid field']);
    exit;
}

// Validate value based on field type
switch ($field) {
    case 'stock':
    case 'priority':
        $value = (int)$value;
        if ($value < 0) {
            echo json_encode(['success' => false, 'message' => 'Value must be positive']);
            exit;
        }
        break;
    case 'price':
    case 'discount':
        $value = (float)$value;
        if ($value < 0) {
            echo json_encode(['success' => false, 'message' => 'Value must be positive']);
            exit;
        }
        break;
    case 'status':
        if (!in_array($value, ['active', 'suspended'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid status']);
            exit;
        }
        break;
}

try {
    // Use prepared statement
    $stmt = $conn->prepare("UPDATE $table SET $field = ?, updated_at = NOW() WHERE id = ?");
    
    // Bind parameters based on type
    if (in_array($field, ['stock', 'priority'])) {
        $stmt->bind_param("ii", $value, $id);
    } elseif (in_array($field, ['price', 'discount'])) {
        $stmt->bind_param("di", $value, $id);
    } else {
        $stmt->bind_param("si", $value, $id);
    }
    
    if ($stmt->execute()) {
        // Log the change for audit trail
        $admin_id = $_SESSION['user_id'] ?? 0;
        $log_stmt = $conn->prepare("INSERT INTO activity_log (user_id, action, table_name, record_id, details) VALUES (?, 'update', ?, ?, ?)");
        $details = json_encode(['field' => $field, 'new_value' => $value]);
        $log_stmt->bind_param("isis", $admin_id, $table, $id, $details);
        $log_stmt->execute();
        
        echo json_encode([
            'success' => true,
            'message' => ucfirst($field) . ' updated successfully',
            'new_value' => $value
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    
} catch (Exception $e) {
    error_log("Inline update error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
