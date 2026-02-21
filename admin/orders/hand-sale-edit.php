<?php
// admin/hand-sale-edit.php - Edit Hand Sale
$sale_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($sale_id > 0) {
    header("Location: hand-sales.php?id=" . $sale_id);
    exit;
} else {
    header("Location: hand-sales.php");
    exit;
}
?>