<?php
// admin/hand-sale-view.php - View Hand Sale Details
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$sale_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($sale_id <= 0) {
    header("Location: sales.php");
    exit;
}

$sale = $conn->query("SELECT * FROM hand_sales WHERE id = $sale_id")->fetch_assoc();

if (!$sale) {
    header("Location: sales.php");
    exit;
}

$sale_items = $conn->query("SELECT * FROM hand_sale_items WHERE sale_id = $sale_id ORDER BY id")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Hand Sale Details</h2>
    <a href="sales.php" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back to Sales
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-box-seam"></i> Sale Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Rate</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sale_items as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['description']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>NPR <?php echo number_format($item['rate'], 2); ?></td>
                                    <td><strong>NPR <?php echo number_format($item['amount'], 2); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                <td><strong>NPR <?php echo number_format($sale['subtotal'], 2); ?></strong></td>
                            </tr>
                            <?php if ($sale['discount_amount'] > 0): ?>
                                <tr>
                                    <td colspan="3" class="text-end">Discount:</td>
                                    <td>NPR <?php echo number_format($sale['discount_amount'], 2); ?></td>
                                </tr>
                            <?php endif; ?>
                            <tr class="table-success">
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong class="h4 mb-0">NPR <?php echo number_format($sale['total_amount'], 2); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Sale Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted">Bill Number</label>
                    <p class="fw-bold mb-0"><?php echo htmlspecialchars($sale['bill_no']); ?></p>
                </div>
                <div class="mb-3">
                    <label class="text-muted">Sale Date</label>
                    <p class="mb-0"><?php echo date('M d, Y', strtotime($sale['sale_date'])); ?></p>
                </div>
                <?php if ($sale['in_words']): ?>
                    <div class="mb-3">
                        <label class="text-muted">In Words</label>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($sale['in_words'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted">Customer Name</label>
                    <p class="fw-bold mb-0"><?php echo htmlspecialchars($sale['customer_name'] ?: 'N/A'); ?></p>
                </div>
                <div class="mb-3">
                    <label class="text-muted">Phone</label>
                    <p class="mb-0"><?php echo htmlspecialchars($sale['customer_phone'] ?: '-'); ?></p>
                </div>
                <div class="mb-3">
                    <label class="text-muted">Address</label>
                    <p class="mb-0"><?php echo htmlspecialchars($sale['customer_address'] ?: '-'); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>