<?php
// admin/api/update_book_priority.php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'CSRF token validation failed']);
    exit;
}

if (!is_logged_in() || !is_admin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$priority = isset($_POST['priority']) ? (int)$_POST['priority'] : 0;

if ($id) {
    $update = $conn->prepare("UPDATE books SET priority = ? WHERE id = ?");
    $update->bind_param("ii", $priority, $id);
    if ($update->execute()) {
        echo json_encode(['success' => true]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Failed to update priority']);

?>