<?php
// admin/sales-report.php - Sales Reports
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

// Get filter parameters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
$sale_type = isset($_GET['sale_type']) ? $_GET['sale_type'] : 'all'; // all, pos, hand

// Build query based on filters
$where_conditions = [];
$params = [];
$types = '';

if ($start_date) {
    $where_conditions[] = "sale_date >= ?";
    $params[] = $start_date;
    $types .= 's';
}

if ($end_date) {
    $where_conditions[] = "sale_date <= ?";
    $params[] = $end_date;
    $types .= 's';
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get POS sales
$pos_sales = [];
if ($sale_type == 'all' || $sale_type == 'pos') {
    $pos_where = str_replace('sale_date', 'sold_at', $where_clause);
    $query = "SELECT s.*, u.name as user_name FROM sales s LEFT JOIN users u ON s.user_id = u.id $pos_where ORDER BY s.sold_at DESC";
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $pos_sales = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Get hand sales
$hand_sales = [];
if ($sale_type == 'all' || $sale_type == 'hand') {
    $query = "SELECT * FROM hand_sales $where_clause ORDER BY sale_date DESC, id DESC";
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $hand_sales = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Calculate totals
$pos_total = array_sum(array_column($pos_sales, 'total_amount'));
$hand_total = array_sum(array_column($hand_sales, 'total_amount'));
$grand_total = $pos_total + $hand_total;

require_once '../includes/header.php';
?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Sales Reports</h2>
            <p class="text-muted">Detailed sales analysis and reporting</p>
        </div>
        <a href="../orders/sales.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Sales
        </a>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sale Type</label>
                    <select name="sale_type" class="form-select">
                        <option value="all" <?php echo ($sale_type == 'all') ? 'selected' : ''; ?>>All Sales</option>
                        <option value="pos" <?php echo ($sale_type == 'pos') ? 'selected' : ''; ?>>POS Sales Only</option>
                        <option value="hand" <?php echo ($sale_type == 'hand') ? 'selected' : ''; ?>>Hand Sales Only</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow-sm h-100" style="border-left: 4px solid #0d6efd !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">POS Sales</p>
                            <h3 class="fw-bold mb-0">NPR <?php echo number_format($pos_total, 2); ?></h3>
                            <small class="text-primary"><?php echo count($pos_sales); ?> Transactions</small>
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
                            <p class="text-muted small text-uppercase fw-bold mb-1">Hand Sales</p>
                            <h3 class="fw-bold" style="color: #6f42c1;">NPR <?php echo number_format($hand_total, 2); ?></h3>
                            <small style="color: #6f42c1;"><?php echo count($hand_sales); ?> Bills</small>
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
                            <p class="text-muted small text-uppercase fw-bold mb-1">Total Revenue</p>
                            <h3 class="text-success fw-bold mb-0">NPR <?php echo number_format($grand_total, 2); ?></h3>
                            <small class="text-success"><?php echo count($pos_sales) + count($hand_sales); ?> Total Sales</small>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- POS Sales Table -->
    <?php if (($sale_type == 'all' || $sale_type == 'pos') && !empty($pos_sales)): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-pc-display-horizontal me-2"></i>POS Sales Details
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Sale #</th>
                                <th>Customer</th>
                                <th>Payment</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pos_sales as $sale): ?>
                                <tr>
                                    <td class="ps-3"><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($sale['sale_number']); ?></span></td>
                                    <td>
                                        <div class="fw-medium"><?php echo htmlspecialchars($sale['customer_name'] ?: 'Walk-in Customer'); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($sale['payment_method']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $sale['payment_status'] == 'paid' ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($sale['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td><span class="fw-bold">NPR <?php echo number_format($sale['total_amount'], 2); ?></span></td>
                                    <td><small class="text-muted"><?php echo date('M d, Y', strtotime($sale['sold_at'])); ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Hand Sales Table -->
    <?php if (($sale_type == 'all' || $sale_type == 'hand') && !empty($hand_sales)): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3" style="background: linear-gradient(to right, #ffffff, #f8f9ff);">
                <h5 class="mb-0 fw-bold" style="color: #6f42c1;">
                    <i class="bi bi-journal-text me-2"></i>Hand Sales Details
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-purple">
                            <tr>
                                <th class="ps-3">Bill No.</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hand_sales as $hs): ?>
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge" style="background-color: #f3e8ff; color: #6b21a8; border: 1px solid #d8b4fe;">
                                            #<?php echo htmlspecialchars($hs['bill_no']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-medium"><?php echo htmlspecialchars($hs['customer_name'] ?: 'N/A'); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($hs['customer_phone'] ?: ''); ?></small>
                                    </td>
                                    <td><span class="fw-bold" style="color: #6f42c1;">NPR <?php echo number_format($hs['total_amount'], 2); ?></span></td>
                                    <td><small class="text-muted"><?php echo date('M d, Y', strtotime($hs['sale_date'])); ?></small></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($pos_sales) && empty($hand_sales)): ?>
        <div class="text-center py-5">
            <i class="bi bi-graph-up fs-1 text-muted mb-3"></i>
            <h5 class="text-muted">No sales data found for the selected period</h5>
            <p class="text-muted">Try adjusting your filters to see more results.</p>
        </div>
    <?php endif; ?>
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
</style>

<?php require_once '../includes/footer.php'; ?>