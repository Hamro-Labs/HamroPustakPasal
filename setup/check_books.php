<?php
require_once 'includes/db.php';
$res = $conn->query("SELECT id, title, description FROM books LIMIT 20");
echo "Books Data:\n";
while($row = $res->fetch_assoc()) {
    echo "ID: {$row['id']} | Title: {$row['title']} | Desc: " . substr($row['description'] ?? 'NULL', 0, 50) . "...\n";
}
?>
