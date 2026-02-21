<?php
// admin/reports.php - Sales and Stock Reports
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$low_stock = $conn->query("SELECT * FROM items WHERE stock < 10 ORDER BY stock ASC")->fetch_all(MYSQLI_ASSOC);
$out_of_stock = $conn->query("SELECT * FROM items WHERE stock = 0 ORDER BY item_name ASC")->fetch_all(MYSQLI_ASSOC);

// Orders (original e-commerce orders)
$sales_by_status = $conn->query("SELECT status, COUNT(*) as count, SUM(total_amount) as total FROM orders GROUP BY status")->fetch_all(MYSQLI_ASSOC);
$top_products = $conn->query("SELECT i.item_name, SUM(oi.quantity) as total_sold, SUM(oi.total_price) as revenue FROM order_items oi JOIN orders o ON oi.order_id = o.id JOIN items i ON oi.item_id = i.id WHERE o.status != 'pending' GROUP BY oi.item_id ORDER BY total_sold DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);

// Sales Module (POS sales)
$daily_sales = $conn->query("SELECT * FROM vw_daily_sales ORDER BY sale_date DESC LIMIT 7")->fetch_all(MYSQLI_ASSOC);
$total_sales_revenue = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM sales WHERE payment_status = 'paid'")->fetch_assoc();
$today_sales = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM sales WHERE DATE(sold_at) = CURDATE() AND payment_status = 'paid'")->fetch_assoc();

// Hand Sales (Manual Billing)
$total_hand_revenue = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM hand_sales")->fetch_assoc();
$today_hand_sales = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM hand_sales WHERE sale_date = CURDATE()")->fetch_assoc();
$daily_hand_sales = $conn->query("SELECT sale_date, COUNT(*) as total_bills, SUM(total_amount) as total_revenue FROM hand_sales GROUP BY sale_date ORDER BY sale_date DESC LIMIT 7")->fetch_all(MYSQLI_ASSOC);

// Purchases Module
$monthly_purchases = $conn->query("SELECT * FROM vw_monthly_purchases ORDER BY purchase_month DESC LIMIT 6")->fetch_all(MYSQLI_ASSOC);
$total_purchase_amount = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM purchases")->fetch_assoc();
$pending_purchases = $conn->query("SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as total FROM purchases WHERE payment_status = 'pending'")->fetch_assoc();

// Top selling items from sales module
$top_sales_items = $conn->query("SELECT i.item_name, SUM(si.quantity) as total_sold, SUM(si.total_price) as revenue 
                                    FROM sale_items si 
                                    JOIN items i ON si.item_id = i.id 
                                    JOIN sales s ON si.sale_id = s.id 
                                    WHERE s.payment_status = 'paid'
                                    GROUP BY si.item_id 
                                    ORDER BY total_sold DESC 
                                    LIMIT 10")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Reports & Analytics</h2>
    <button onclick="window.print()" class="btn btn-outline-secondary no-print">
        <i class="bi bi-printer"></i> Print Reports
    </button>
</div>

<!-- Combined Revenue Overview -->
<div class="card shadow-sm border-0 mb-4" style="background: linear-gradient(135deg, #0d6efd, #0043a8); color: white;">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <p class="mb-1 opacity-75 text-uppercase fw-bold small">Total Combined Revenue (POS + Hand Sales)</p>
                <h1 class="display-4 fw-bold mb-0">NPR <?php echo number_format($total_sales_revenue['total'] + $total_hand_revenue['total'], 2); ?></h1>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="mt-3 mt-md-0">
                    <p class="mb-1 opacity-75 small">Today's Combined Earnings</p>
                    <h3 class="fw-bold">NPR <?php echo number_format($today_sales['total'] + $today_hand_sales['total'], 2); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- POS Summary -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0 small fw-bold text-uppercase"><i class="bi bi-laptop me-2"></i>POS Sales</h5>
            </div>
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Total POS Revenue</p>
                <h4 class="text-success fw-bold">NPR <?php echo number_format($total_sales_revenue['total'], 0); ?></h4>
                <hr class="my-2">
                <p class="text-muted mb-1 small">Today's POS</p>
                <h5 class="text-primary mb-0">NPR <?php echo number_format($today_sales['total'], 0); ?></h5>
            </div>
        </div>
    </div>
    <!-- Hand Sales Summary -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header text-white" style="background-color: #6f42c1;">
                <h5 class="mb-0 small fw-bold text-uppercase"><i class="bi bi-pencil-square me-2"></i>Hand Sales</h5>
            </div>
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Total Hand Revenue</p>
                <h4 style="color: #6f42c1;" class="fw-bold">NPR <?php echo number_format($total_hand_revenue['total'], 0); ?></h4>
                <hr class="my-2">
                <p class="text-muted mb-1 small">Today's Hand Sales</p>
                <h5 class="text-info mb-0">NPR <?php echo number_format($today_hand_sales['total'], 0); ?></h5>
            </div>
        </div>
    </div>
    <!-- Purchases Summary -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0 small fw-bold text-uppercase"><i class="bi bi-cart-plus me-2"></i>Purchases</h5>
            </div>
            <div class="card-body text-center">
                <p class="text-muted mb-1 small">Total Purchases</p>
                <h4 class="text-info fw-bold">NPR <?php echo number_format($total_purchase_amount['total'], 0); ?></h4>
                <hr class="my-2">
                <p class="text-muted mb-1 small">Pending to Pay</p>
                <h5 class="text-warning mb-0">NPR <?php echo number_format($pending_purchases['total'], 0); ?></h5>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- POS Daily Log -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-success"><i class="bi bi-calendar-check me-2"></i>Recent POS Daily Logs</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Date</th><th>Sales</th><th>Revenue</th></tr></thead>
                        <tbody>
                            <?php if (empty($daily_sales)): ?>
                                <tr><td colspan="3" class="text-center py-3">No sales data</td></tr>
                            <?php else: ?>
                                <?php foreach ($daily_sales as $sale): ?>
                                    <tr>
                                        <td class="ps-3"><?php echo date('M d, Y', strtotime($sale['sale_date'])); ?></td>
                                        <td><?php echo $sale['total_sales']; ?> txns</td>
                                        <td class="fw-bold text-success">NPR <?php echo number_format($sale['total_revenue'], 0); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Hand Sales Daily Log -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold" style="color: #6f42c1;"><i class="bi bi-journal-text me-2"></i>Recent Hand Sales Daily Logs</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Date</th><th>Bills</th><th>Revenue</th></tr></thead>
                        <tbody>
                            <?php if (empty($daily_hand_sales)): ?>
                                <tr><td colspan="3" class="text-center py-3">No manual bills data</td></tr>
                            <?php else: ?>
                                <?php foreach ($daily_hand_sales as $hs): ?>
                                    <tr>
                                        <td class="ps-3"><?php echo date('M d, Y', strtotime($hs['sale_date'])); ?></td>
                                        <td><?php echo $hs['total_bills']; ?> bills</td>
                                        <td class="fw-bold" style="color: #6f42c1;">NPR <?php echo number_format($hs['total_revenue'], 0); ?></td>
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

<div class="row g-4 mb-4">
    <!-- Top POS Products -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white border-0 py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-trophy me-2"></i>Top 5 Products (POS)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th class="ps-3">Item</th><th class="text-center">Sold</th><th>Revenue</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($top_sales_items, 0, 5) as $product): ?>
                                <tr>
                                    <td class="ps-3"><?php echo htmlspecialchars($product['item_name']); ?></td>
                                    <td class="text-center badge bg-light text-dark mt-2 border ms-3"><?php echo $product['total_sold']; ?></td>
                                    <td class="fw-bold">NPR <?php echo number_format($product['revenue'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Low Stock Alert -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Low Stock Alert</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Product</th><th class="text-center">Stock</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($low_stock, 0, 5) as $item): ?>
                                <tr>
                                    <td class="ps-3"><?php echo htmlspecialchars($item['item_name']); ?></td>
                                    <td class="text-center"><span class="badge bg-warning"><?php echo $item['stock']; ?></span></td>
                                    <td><a href="../stationery/edit-item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-link py-0 text-decoration-none">Restock</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
