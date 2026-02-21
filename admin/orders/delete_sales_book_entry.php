<?php
// admin/delete_sales_book_entry.php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

require_admin();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM sales_book WHERE id = $id");
}

header("Location: bikri-history.php?status=deleted");
exit;
?>
