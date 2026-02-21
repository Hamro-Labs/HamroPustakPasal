<?php
require_once 'includes/db.php';
$res = $conn->query("DESCRIBE books");
$report = "--- Table: books ---\n";
while ($row = $res->fetch_assoc()) {
    $report .= "{$row['Field']} - {$row['Type']}\n";
}
file_put_contents('books_schema.txt', $report);
echo "Done";
?>
