<?php
// admin/sale-view.php - View Sale Details
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$sale_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($sale_id <= 0) {
    header("Location: sales.php");
    exit;
}

$sale = $conn->query("
    SELECT s.*, u.name as user_name, u.email as user_email, u.phone as user_phone
    FROM sales s
    LEFT JOIN users u ON s.user_id = u.id
    WHERE s.id = $sale_id
")->fetch_assoc();

if (!$sale) {
    header("Location: sales.php");
    exit;
}

$sale_items = $conn->query("
    SELECT si.*, 
           COALESCE(i.item_name, b.title) as item_name, 
           COALESCE(i.sku, 'BOOK-' || b.id) as sku,
           si.item_type
    FROM sale_items si
    LEFT JOIN items i ON si.item_id = i.id AND si.item_type = 'item'
    LEFT JOIN books b ON si.item_id = b.id AND si.item_type = 'book'
    WHERE si.sale_id = $sale_id
")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Sale Details</h2>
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
                                                <th>Product</th>
                                                <th>SKU</th>
                                                <th>Quantity</th>
                                                <th>Unit Price</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($sale_items as $item): ?>
                                                <tr>
                                                    <td>
                                                        <?php if (isset($item['item_type']) && $item['item_type'] === 'book'): ?>
                                                            <span class="badge bg-info text-dark me-1">Book</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary me-1">Item</span>
                                                        <?php endif; ?>
                                                        <?php echo htmlspecialchars($item['item_name']); ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($item['sku'] ?? '-'); ?></td>
                                                    <td><?php echo $item['quantity']; ?></td>
                                                    <td>NPR <?php echo number_format($item['unit_price'], 2); ?></td>
                                                    <td><strong>NPR <?php echo number_format($item['total_price'], 2); ?></strong></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                                <td><strong>NPR <?php echo number_format($sale['subtotal'], 2); ?></strong></td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-end">Discount:</td>
                                                <td>NPR <?php echo number_format($sale['discount_amount'], 2); ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-end">Tax:</td>
                                                <td>NPR <?php echo number_format($sale['tax_amount'], 2); ?></td>
                                            </tr>
                                            <tr class="table-success">
                                                <td colspan="4" class="text-end"><strong>Total:</strong></td>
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
                                    <label class="text-muted">Sale Number</label>
                                    <p class="fw-bold mb-0"><?php echo htmlspecialchars($sale['sale_number']); ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="text-muted">Payment Status</label>
                                    <p class="mb-0">
                                        <?php
                                        $badge_class = 'success';
                                        if ($sale['payment_status'] == 'pending') $badge_class = 'warning';
                                        ?>
                                        <span class="badge bg-<?php echo $badge_class; ?>">
                                            <?php echo ucfirst($sale['payment_status']); ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="mb-3">
                                    <label class="text-muted">Payment Method</label>
                                    <p class="mb-0"><?php echo ucfirst(htmlspecialchars($sale['payment_method'])); ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="text-muted">Sale Date</label>
                                    <p class="mb-0"><?php echo date('M d, Y h:i A', strtotime($sale['sold_at'])); ?></p>
                                </div>
                                <?php if ($sale['notes']): ?>
                                    <div class="mb-3">
                                        <label class="text-muted">Notes</label>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($sale['notes'])); ?></p>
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
                                    <p class="fw-bold mb-0"><?php echo htmlspecialchars($sale['customer_name'] ?: ($sale['user_name'] ?? 'Walk-in Customer')); ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="text-muted">Phone</label>
                                    <p class="mb-0"><?php echo htmlspecialchars($sale['customer_phone'] ?: ($sale['user_phone'] ?? '-')); ?></p>
                                </div>
                                <?php if ($sale['user_email']): ?>
                                    <div class="mb-3">
                                        <label class="text-muted">Email</label>
                                        <p class="mb-0"><?php echo htmlspecialchars($sale['user_email']); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
