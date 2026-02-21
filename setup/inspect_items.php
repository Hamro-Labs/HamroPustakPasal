<?php
require_once 'includes/db.php';
$res = $conn->query("DESCRIBE items");
$report = "--- Table: items ---\n";
while ($row = $res->fetch_assoc()) {
    $report .= "{$row['Field']} - {$row['Type']}\n";
}
file_put_contents('items_schema.txt', $report);
echo "Done";
?>
