<?php
// admin/sale-delete.php - Delete Sale
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $sale_id = (int)$_POST['id'];
    
    // Get sale items to restore stock
    $stmt = $conn->prepare("SELECT item_id, item_type, quantity FROM sale_items WHERE sale_id = ?");
    $stmt->bind_param("i", $sale_id);
    $stmt->execute();
    $sale_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    foreach ($sale_items as $item) {
        // Restore stock based on item type
        $type = $item['item_type'] ?? 'item'; 
        $table = ($type === 'book') ? 'books' : 'items';
        
        // Note: Table name cannot be bound, but we are whitelisting it here
        if ($table !== 'books' && $table !== 'items') $table = 'items';

        $u_stmt = $conn->prepare("UPDATE $table SET stock = stock + ? WHERE id = ?");
        $u_stmt->bind_param("ii", $item['quantity'], $item['item_id']);
        $u_stmt->execute();
    }
    
    // Delete sale (items will be deleted due to CASCADE)
    $d_stmt = $conn->prepare("DELETE FROM sales WHERE id = ?");
    $d_stmt->bind_param("i", $sale_id);
    $d_stmt->execute();

    header("Location: sales.php?msg=deleted");
    exit;
} else {
    header("Location: sales.php");
    exit;
}
