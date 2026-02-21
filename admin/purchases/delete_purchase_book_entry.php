<?php
// admin/delete_purchase_book_entry.php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

require_admin();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM purchase_book WHERE id = $id");
}

header("Location: kharid-history.php?status=deleted");
exit;
?>
