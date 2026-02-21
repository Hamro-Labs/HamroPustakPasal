<?php
require_once 'includes/db.php';
$books = $conn->query("SELECT id, title, author, is_active, deleted_at FROM books")->fetch_all(MYSQLI_ASSOC);
echo "Total Books: " . count($books) . "\n";
print_r($books);

$items = $conn->query("SELECT id, item_name, is_active FROM items")->fetch_all(MYSQLI_ASSOC);
echo "Total Items: " . count($items) . "\n";
print_r($items);
?>
