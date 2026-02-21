<?php
/**
 * Sales Management Page
 */

require_once '../../includes/db.php';
require_once '../../includes/auth.php';


// Check admin access
if (!is_logged_in() || !is_admin()) {
    header('Location: ../login.php');
    exit;
}

$page_title = 'Sales Management - Admin';
$current_page = 'sales.php';



$error = '';
$success = '';

// Get all POS sales
$sales = $conn->query("
    SELECT s.*, u.name as user_name, u.email as user_email
    FROM sales s
    LEFT JOIN users u ON s.user_id = u.id
    ORDER BY s.sold_at DESC
")->fetch_all(MYSQLI_ASSOC);

// Get all Hand/Manual sales
$hand_sales = $conn->query("
    SELECT * FROM hand_sales 
    ORDER BY sale_date DESC, id DESC
")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<!-- Your page content here -->
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-graph-up me-2"></i>Sales Management</h1>
        <p class="text-muted mb-0">Manage sales transactions and records</p>
    </div>
    <button class="btn btn-outline-secondary sidebar-collapse-btn d-none d-lg-block" id="sidebarCollapseBtn">
        <i class="bi bi-layout-sidebar-inset"></i>
    </button>
</div>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Sales Overview</h2>
            <p class="text-muted">Monitor both digital and manual sales records</p>
        </div>
        <div class="d-flex gap-2">
            <a href="hand-sales.php" class="btn btn-outline-primary">
                <i class="bi bi-pencil-square"></i> New Hand Sale
            </a>
            <a href="sale-form.php" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> New POS Sale
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #0d6efd !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">POS Sales</p>
                            <h3 class="fw-bold mb-0">NPR <?php echo number_format(array_sum(array_column($sales, 'total_amount')), 2); ?></h3>
                            <small class="text-primary"><?php echo count($sales); ?> Transactions</small>
                        </div>
                        <i class="bi bi-laptop fs-1 text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #6f42c1 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Hand Sales (Manual)</p>
                            <h3 class="fw-bold" style="color: #6f42c1;">NPR <?php echo number_format(array_sum(array_column($hand_sales, 'total_amount')), 2); ?></h3>
                            <small style="color: #6f42c1;"><?php echo count($hand_sales); ?> Manual Bills</small>
                        </div>
                        <i class="bi bi-pencil-square fs-1 opacity-25" style="color: #6f42c1;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #198754 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Combined Revenue</p>
                            <h3 class="text-success fw-bold mb-0">NPR <?php echo number_format(array_sum(array_column($sales, 'total_amount')) + array_sum(array_column($hand_sales, 'total_amount')), 2); ?></h3>
                            <small class="text-success">Total Earnings</small>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Row -->
    <div class="row g-4">
        <!-- POS Sales Table -->
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-primary">
                            <i class="bi bi-pc-display-horizontal me-2"></i>Recent POS Sales
                        </h5>
                        <a href="../reports/sales-report.php" class="btn btn-sm btn-link text-decoration-none">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Sale #</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($sales)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">No POS sales found.</td></tr>
                                <?php else: ?>
                                    <?php foreach (array_slice($sales, 0, 10) as $sale): ?>
                                        <tr>
                                            <td class="ps-3"><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($sale['sale_number']); ?></span></td>
                                            <td>
                                                <div class="fw-medium"><?php echo htmlspecialchars($sale['customer_name'] ?: 'Walk-in Customer'); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($sale['payment_method']); ?></small>
                                            </td>
                                            <td><span class="fw-bold">NPR <?php echo number_format($sale['total_amount'], 2); ?></span></td>
                                            <td><small class="text-muted"><?php echo date('M d, Y', strtotime($sale['sold_at'])); ?></small></td>
                                            <td class="text-center">
                                                <a href="sale-view.php?id=<?php echo $sale['id']; ?>" class="btn btn-sm btn-outline-primary rounded-circle">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="sale-edit.php?id=<?php echo $sale['id']; ?>" class="btn btn-sm btn-outline-warning rounded-circle">
                                                    <i class="bi bi-pen"></i>
                                                </a>
                                                <a href="sale-delete.php?id=<?php echo $sale['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle">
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
<br>
<br>
        <!-- Hand Sales Table -->
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3" style="background: linear-gradient(to right, #ffffff, #f8f9ff);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold" style="color: #6f42c1;">
                            <i class="bi bi-journal-text me-2"></i>Hand/Manual Bills
                        </h5>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-purple">
                                <tr>
                                    <th class="ps-3">Bill No.</th>
                                    <th>Party Name</th>
                                    <th>Amount</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($hand_sales)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">No manual bills recorded yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach (array_slice($hand_sales, 0, 10) as $hs): ?>
                                        <tr>
                                            <td class="ps-3">
                                                <span class="badge" style="background-color: #f3e8ff; color: #6b21a8; border: 1px solid #d8b4fe;">
                                                    #<?php echo htmlspecialchars($hs['bill_no']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-medium"><?php echo htmlspecialchars($hs['customer_name'] ?: 'N/A'); ?></div>
                                                <small class="text-muted"><?php echo date('M d, Y', strtotime($hs['sale_date'])); ?></small>
                                            </td>
                                            <td><span class="fw-bold" style="color: #6f42c1;">NPR <?php echo number_format($hs['total_amount'], 2); ?></span></td>
                                            <td class="text-center">
                                               <a href="hand-sale-view.php?id=<?php echo $hs['id']; ?>" class="btn btn-sm btn-outline-primary rounded-circle">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="hand-sale-edit.php?id=<?php echo $hs['id']; ?>" class="btn btn-sm btn-outline-warning rounded-circle">
                                                    <i class="bi bi-pen"></i>
                                                </a>
                                                <a href="hand-sale-delete.php?id=<?php echo $hs['id']; ?>" class="btn btn-sm btn-outline-danger rounded-circle">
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

</div>

<?php include '../includes/footer.php'; ?>


