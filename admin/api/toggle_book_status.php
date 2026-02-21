<?php
// admin/api/toggle_book_status.php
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

if ($id) {
    // Check current status
    $stmt = $conn->prepare("SELECT is_active FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res) {
        $new_status = $res['is_active'] ? 0 : 1;
        $update = $conn->prepare("UPDATE books SET is_active = ? WHERE id = ?");
        $update->bind_param("ii", $new_status, $id);
        if ($update->execute()) {
            echo json_encode(['success' => true, 'new_status' => $new_status]);
            exit;
        }
    }
}

echo json_encode(['success' => false, 'message' => 'Failed to toggle status']);

