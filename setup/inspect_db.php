<?php
require_once 'includes/db.php';

function describeTable($conn, $table) {
    $out = "--- Table: $table ---\n";
    $res = $conn->query("DESCRIBE `$table` ");
    if (!$res) {
        $out .= "Table does not exist.\n";
        return $out;
    }
    while ($row = $res->fetch_assoc()) {
        $out .= "{$row['Field']} - {$row['Type']} - {$row['Null']} - {$row['Key']} - {$row['Default']} - {$row['Extra']}\n";
    }
    return $out;
}

$report = describeTable($conn, 'orders');
$report .= "\n" . describeTable($conn, 'order_items');
file_put_contents('db_schema_report.txt', $report);
echo "Done";
?>
