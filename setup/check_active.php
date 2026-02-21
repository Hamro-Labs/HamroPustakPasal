<?php
require_once 'includes/db.php';
$active_books = $conn->query("SELECT id, title FROM books WHERE is_active = 1 AND deleted_at IS NULL")->fetch_all(MYSQLI_ASSOC);
echo "Active Books: " . count($active_books) . "\n";
print_r($active_books);
?>
