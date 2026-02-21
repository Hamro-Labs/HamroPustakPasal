<?php
// admin/hand-sale-delete.php - Delete Hand Sale
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $sale_id = (int)$_POST['id'];

    // Begin transaction
    $conn->begin_transaction();

    try {
        // Delete sale items first (due to foreign key)
        $conn->query("DELETE FROM hand_sale_items WHERE sale_id = $sale_id");

        // Delete sale
        $stmt = $conn->prepare("DELETE FROM hand_sales WHERE id = ?");
        $stmt->bind_param("i", $sale_id);
        $stmt->execute();

        $conn->commit();
        header("Location: sales.php?msg=deleted");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        die("Delete failed: " . $e->getMessage());
    }
} else {
    header("Location: sales.php");
    exit;
}
?>