<?php
// admin/purchases.php - Purchases Management
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'deleted') {
        $success = 'Purchase deleted successfully.';
    }
}

// Get all system purchases
$purchases = $conn->query("
    SELECT p.*, s.supplier_name as supplier_name
    FROM purchases p
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    ORDER BY p.purchased_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Get all manual purchases (purchase_book)
$manual_purchases = $conn->query("
    SELECT * FROM purchase_book
    ORDER BY purchase_date DESC, id DESC
")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Purchases Management</h2>
            <p class="text-muted">Monitor both system and manual purchase records</p>
        </div>
        <div class="d-flex gap-2">
            <a href="kharid-entry-form.php" class="btn btn-outline-primary">
                <i class="bi bi-pencil-square"></i> New Manual Purchase
            </a>
            <!-- Assuming there is a system purchase form -->
            <a href="#" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> New System Purchase
            </a>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #0d6efd !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">System Purchases</p>
                            <h3 class="fw-bold mb-0">NPR <?php echo number_format(array_sum(array_column($purchases, 'total_amount')), 2); ?></h3>
                            <small class="text-primary"><?php echo count($purchases); ?> Transactions</small>
                        </div>
                        <i class="bi bi-cart-check fs-1 text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #6f42c1 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Manual Purchases</p>
                            <h3 class="fw-bold" style="color: #6f42c1;">NPR <?php echo number_format(array_sum(array_column($manual_purchases, 'total_amount')), 2); ?></h3>
                            <small style="color: #6f42c1;"><?php echo count($manual_purchases); ?> Manual Bills</small>
                        </div>
                        <i class="bi bi-journal-text fs-1 opacity-25" style="color: #6f42c1;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #198754 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Total Purchases</p>
                            <h3 class="text-success fw-bold mb-0">NPR <?php echo number_format(array_sum(array_column($purchases, 'total_amount')) + array_sum(array_column($manual_purchases, 'total_amount')), 2); ?></h3>
                            <small class="text-success">Total Spent</small>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="row g-4">
        <!-- System Purchases Table -->
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-primary">
                            <i class="bi bi-cart-check me-2"></i>Recent System Purchases
                        </h5>
                        <a href="#" class="btn btn-sm btn-link text-decoration-none">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Purchase #</th>
                                    <th>Supplier</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($purchases)): ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">No system purchases found.</td></tr>
                                <?php else: ?>
                                    <?php foreach (array_slice($purchases, 0, 10) as $purchase): ?>
                                        <tr>
                                            <td class="ps-3"><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($purchase['purchase_number']); ?></span></td>
                                            <td>
                                                <div class="fw-medium"><?php echo htmlspecialchars($purchase['supplier_name'] ?: 'N/A'); ?></div>
                                            </td>
                                            <td><span class="fw-bold">NPR <?php echo number_format($purchase['total_amount'], 2); ?></span></td>
                                            <td>
                                                <span class="badge bg-<?php echo $purchase['payment_status'] == 'paid' ? 'success' : ($purchase['payment_status'] == 'pending' ? 'warning' : 'info'); ?>">
                                                    <?php echo ucfirst($purchase['payment_status']); ?>
                                                </span>
                                            </td>
                                            <td><small class="text-muted"><?php echo date('M d, Y', strtotime($purchase['purchased_at'])); ?></small></td>
                                            <td class="text-center">
                                                <!-- Assuming view/edit/delete exist -->
                                                <a href="#" class="btn btn-sm btn-outline-primary rounded-circle">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-outline-warning rounded-circle">
                                                    <i class="bi bi-pen"></i>
                                                </a>
                                                <form method="POST" action="purchase-delete.php" class="d-inline" onsubmit="return confirm('Delete this purchase?');">
                                                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                    <input type="hidden" name="id" value="<?php echo $purchase['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Manual Purchases Table -->
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3" style="background: linear-gradient(to right, #ffffff, #f8f9ff);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold" style="color: #6f42c1;">
                            <i class="bi bi-journal-text me-2"></i>Manual Purchase Bills
                        </h5>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-purple">
                                <tr>
                                    <th class="ps-3">Bill No.</th>
                                    <th>Supplier</th>
                                    <th>Amount</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($manual_purchases)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">No manual purchases recorded yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach (array_slice($manual_purchases, 0, 10) as $mp): ?>
                                        <tr>
                                            <td class="ps-3">
                                                <span class="badge" style="background-color: #f3e8ff; color: #6b21a8; border: 1px solid #d8b4fe;">
                                                    #<?php echo htmlspecialchars($mp['invoice_no']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-medium"><?php echo htmlspecialchars($mp['supplier_name'] ?: 'N/A'); ?></div>
                                                <small class="text-muted"><?php echo date('M d, Y', strtotime($mp['purchase_date'])); ?></small>
                                            </td>
                                            <td><span class="fw-bold" style="color: #6f42c1;">NPR <?php echo number_format($mp['total_amount'], 2); ?></span></td>
                                            <td class="text-center">
                                                <a href="print_purchase_voucher.php?id=<?php echo $mp['id']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle" title="Print">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                                <a href="edit_purchase_book_entry.php?id=<?php echo $mp['id']; ?>" class="btn btn-sm btn-outline-primary rounded-circle" title="Edit">
                                                    <i class="bi bi-pen"></i>
                                                </a>
                                                <a href="delete_purchase_book_entry.php?id=<?php echo $mp['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle" title="Delete" onclick="return confirm('Delete this entry?');">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    transition: transform 0.2s;
}
.stat-card:hover {
    transform: translateY(-5px);
}
.text-purple {
    color: #6f42c1;
}
.btn-outline-purple:hover {
    background-color: #6f42c1;
    color: white !important;
}
</style>

<?php require_once '../includes/footer.php'; ?>