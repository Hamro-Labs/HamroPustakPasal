<?php
require_once 'includes/db.php';
$res = $conn->query("SHOW INDEX FROM wishlist");
while ($row = $res->fetch_assoc()) {
    print_r($row);
}
?>
