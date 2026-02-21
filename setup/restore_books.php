<?php
require_once 'includes/db.php';
// Activate and restore all books for testing
$conn->query("UPDATE books SET is_active = 1, deleted_at = NULL");
echo "Restored and activated all books. Row count: " . $conn->affected_rows;
?>
