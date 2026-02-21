<?php
require_once 'includes/db.php';
$res = $conn->query("SHOW INDEX FROM books");
echo "Table Indexes:\n";
while($row = $res->fetch_assoc()) {
    echo "{$row['Table']} | {$row['Key_name']} | {$row['Column_name']} | {$row['Index_type']}\n";
}
?>
