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
        $customerNames = $_POST['customerName'] ?? [];
        $customerIds = $_POST['customerId'] ?? [];
        $panNos = $_POST['panNo'] ?? [];
        $amounts = $_POST['amount'] ?? [];

        // Prepare statement
        $stmt = $conn->prepare("INSERT INTO sales_book (sale_date, invoice_no, customer_pan, total_amount, customer_id, customer_name) VALUES (?, ?, ?, ?, ?, ?)");

        if (count($dates) > 0) {
            for ($i = 0; $i < count($dates); $i++) {
                // Ensure required fields
                if (empty($dates[$i]) || empty($billNos[$i]) || empty($amounts[$i])) {
                    continue; // Skip empty/incomplete rows
                }

                $date = $dates[$i];
                $invoiceNo = $billNos[$i];
                $customerName = $customerNames[$i] ?? null;
                // Use NULL for manual entries (when customer is not from dropdown)
                $customerId = !empty($customerIds[$i]) ? intval($customerIds[$i]) : null;
                $panNo = $panNos[$i] ?? '';
                $amount = floatval($amounts[$i]);

                // Basic validation
                if (!$customerName) {
                    throw new Exception("Row " . ($i+1) . ": Customer Name is required.");
                }

                $stmt->bind_param("sssdis", 
                    $date, 
                    $invoiceNo, 
                    $panNo, 
                    $amount, 
                    $customerId, // Integer (0 for manual entries, >0 for linked customers)
                    $customerName
                );
                $stmt->execute();
            }
        }
        
        $conn->commit();
        
        // Success: Redirect back
        header("Location: bikri-entry-form.php?status=success");
        exit;

    } catch (Exception $e) {
        if ($conn->in_transaction) {
            $conn->rollback();
        }
        // Failure: Redirect with error
        $errorMsg = urlencode($e->getMessage());
        header("Location: bikri-entry-form.php?status=error&message=$errorMsg");
        exit;
    }
}
?>
