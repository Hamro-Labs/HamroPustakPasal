<?php
require_once '../../includes/db.php';

header('Content-Type: application/json');

try {
    // Select customers (users with role 'user')
    // users table: id, name, email, phone...
    $query = "SELECT id, name as customer_name, email, phone FROM users ORDER BY name";
    $result = $conn->query($query);
    
    $customers = [];
    while ($row = $result->fetch_assoc()) {
        // Add empty fields to match expectations if needed, or just standard ones
        $row['pan_number'] = ''; // Users don't have PAN in default schema
        $row['address'] = '';    // Users don't have address
        $customers[] = $row;
    }
    
    echo json_encode($customers);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
