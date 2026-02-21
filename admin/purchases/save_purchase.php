<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $conn->begin_transaction();

        // Get arrays from POST
        $dates = $_POST['date'] ?? [];
        $billNos = $_POST['billNo'] ?? [];
        $supplierNames = $_POST['supplierName'] ?? [];
        $supplierIds = $_POST['supplierId'] ?? [];
        $panNos = $_POST['panNo'] ?? [];
        $amounts = $_POST['amount'] ?? [];

        // Prepare statement
        $stmt = $conn->prepare("INSERT INTO purchase_book (purchase_date, invoice_no, supplier_pan, total_amount, supplier_id, supplier_name) VALUES (?, ?, ?, ?, ?, ?)");

        if (count($dates) > 0) {
            for ($i = 0; $i < count($dates); $i++) {
                // Ensure required fields
                if (empty($dates[$i]) || empty($billNos[$i]) || empty($amounts[$i])) {
                    continue; // Skip empty/incomplete rows
                }

                $date = $dates[$i];
                $invoiceNo = $billNos[$i];
                $supplierName = $supplierNames[$i] ?? null;
                // Use NULL for manual entries (when supplier is not from dropdown)
                $supplierId = !empty($supplierIds[$i]) ? intval($supplierIds[$i]) : null;
                $panNo = $panNos[$i] ?? '';
                $amount = floatval($amounts[$i]);

                // Basic validation
                if (!$supplierName) {
                    throw new Exception("Row " . ($i+1) . ": Supplier Name is required.");
                }

                $stmt->bind_param("sssdis", 
                    $date, 
                    $invoiceNo, 
                    $panNo, 
                    $amount, 
                    $supplierId, // Integer (0 for manual entries, >0 for linked suppliers)
                    $supplierName
                );
                $stmt->execute();
            }
        }
        
        $conn->commit();
        
        // Success: Redirect back
        header("Location: kharid-entry-form.php?status=success");
        exit;

    } catch (Exception $e) {
        if ($conn->in_transaction) {
            $conn->rollback();
        }
        // Failure: Redirect with error
        $errorMsg = urlencode($e->getMessage());
        header("Location: kharid-entry-form.php?status=error&message=$errorMsg");
        exit;
    }
}
?>