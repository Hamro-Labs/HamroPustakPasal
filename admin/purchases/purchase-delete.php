<?php
// admin/purchase-delete.php - Delete Purchase
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $purchase_id = (int)$_POST['id'];
    
    // Get purchase items to restore stock
    $stmt = $conn->prepare("SELECT item_id, quantity FROM purchase_items WHERE purchase_id = ?");
    $stmt->bind_param("i", $purchase_id);
    $stmt->execute();
    $purchase_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    foreach ($purchase_items as $item) {
        // Restore stock (subtracting what was bought)
        $u_stmt = $conn->prepare("UPDATE items SET stock = stock - ? WHERE id = ?");
        $u_stmt->bind_param("ii", $item['quantity'], $item['item_id']);
        $u_stmt->execute();
    }
    
    // Delete purchase (items will be deleted due to CASCADE if foreign key is set correctly)
    $d_stmt = $conn->prepare("DELETE FROM purchases WHERE id = ?");
    $d_stmt->bind_param("i", $purchase_id);
    $d_stmt->execute();

    header("Location: purchases.php?msg=deleted");
    exit;
} else {
    header("Location: purchases.php");
    exit;
}
