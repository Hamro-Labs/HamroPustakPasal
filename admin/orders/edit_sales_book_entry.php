<?php
// admin/edit_sales_book_entry.php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_once '../includes/header.php';

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = (int)$_GET['id'];
$entry = $conn->query("SELECT * FROM sales_book WHERE id = $id")->fetch_assoc();

if (!$entry) {
    die("Entry not found");
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sale_date = $_POST['sale_date'];
    $invoice_no = $_POST['invoice_no'];
    $customer_name = $_POST['customer_name'];
    $customer_pan = $_POST['customer_pan'];
    $total_amount = (float)$_POST['total_amount'];

    $stmt = $conn->prepare("UPDATE sales_book SET sale_date=?, invoice_no=?, customer_name=?, customer_pan=?, total_amount=? WHERE id=?");
    $stmt->bind_param("ssssdi", $sale_date, $invoice_no, $customer_name, $customer_pan, $total_amount, $id);
    
    if ($stmt->execute()) {
        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: 'Entry updated successfully!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href='bikri-history.php';
                });
            });
        </script>";
    } else {
        $error = "Error updating entry.";
    }
}
?>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Sales Entry #<?php echo $id; ?></h5>
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Date</label>
                        <input type="date" name="sale_date" class="form-control" value="<?php echo $entry['sale_date']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bill No</label>
                        <input type="text" name="invoice_no" class="form-control" value="<?php echo htmlspecialchars($entry['invoice_no']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Customer Name</label>
                        <input type="text" name="customer_name" class="form-control" value="<?php echo htmlspecialchars($entry['customer_name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">PAN No</label>
                        <input type="text" name="customer_pan" class="form-control" value="<?php echo htmlspecialchars($entry['customer_pan']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amount (Rs)</label>
                        <input type="number" step="0.01" name="total_amount" class="form-control" value="<?php echo $entry['total_amount']; ?>" required>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Entry</button>
                    <a href="bikri-history.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
