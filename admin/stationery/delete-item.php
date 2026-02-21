<?php
// admin/delete-item.php - Delete Product Handler
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $id = (int)$_POST['id'];
    
    // Delete the item (cascade will handle related records if set in DB)
    $stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: items.php?msg=deleted");
    } else {
        header("Location: items.php?error=delete_failed");
    }
} else {
    header("Location: items.php");
}
exit;
?>
