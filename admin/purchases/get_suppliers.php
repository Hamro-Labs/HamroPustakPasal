<?php
require_once '../../includes/db.php';

header('Content-Type: application/json');

try {
    $query = "SELECT id, supplier_name, pan_number, address, phone FROM suppliers WHERE is_active = 1 ORDER BY supplier_name";
    $result = $conn->query($query);
    
    $suppliers = [];
    while ($row = $result->fetch_assoc()) {
        $suppliers[] = $row;
    }
    
    echo json_encode($suppliers);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>