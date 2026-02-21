<?php
// admin/index.php - Premium Admin Dashboard
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once 'includes/header.php';

// Helper to safe query sums
function get_sum($conn, $table, $column = 'total_amount', $date_col = null, $date_val = null) {
    try {
        $sql = "SELECT COALESCE(SUM($column), 0) as total FROM $table";
        if ($date_col && $date_val) {
            $sql .= " WHERE DATE($date_col) = '$date_val'";
        }
        $result = $conn->query($sql);
        return $result ? (float)$result->fetch_assoc()['total'] : 0;
    } catch (Exception $e) {
        return 0;
    }
}

$stats = get_dashboard_stats($conn);

// 1. Total Sales Calculation (POS + Hand + Sales Book)
$pos_sales = get_sum($conn, 'sales');
$hand_sales = get_sum($conn, 'hand_sales');
$book_sales = get_sum($conn, 'sales_book'); // New Register
$total_sales = $pos_sales + $hand_sales + $book_sales;

// 2. Total Purchases Calculation (Purchases + Purchase Book)
$sys_purchases = get_sum($conn, 'purchases');
$book_purchases = get_sum($conn, 'purchase_book'); // New Register
$total_purchases = $sys_purchases + $book_purchases;

// 3. Book Count
$book_count = 0;
try {
    $res = $conn->query("SELECT COUNT(*) as cnt FROM books WHERE deleted_at IS NULL");
    $book_count = $res ? $res->fetch_assoc()['cnt'] : 0;
} catch (Exception $e) {}

// 4. Low Stock
$low_stock_items = [];
try {
    $res = $conn->query("SELECT * FROM items WHERE stock < 10 ORDER BY stock ASC LIMIT 5");
    if ($res) $low_stock_items = $res->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {}

// 5. Weekly Data (Last 7 Days)
$labels = [];
$totals = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('D', strtotime("-$i days"));

    $d_pos = get_sum($conn, 'sales', 'total_amount', 'sold_at', $date);
    $d_hand = get_sum($conn, 'hand_sales', 'total_amount', 'sale_date', $date);
    $d_book = get_sum($conn, 'sales_book', 'total_amount', 'sale_date', $date);

    $totals[] = $d_pos + $d_hand + $d_book;
}

// 6. Recent Activity (Merge Orders and Register Entries)
// For simplicity, we'll stick to listing recent System Orders for now, 
// as Register entries don't strictly have "Status" fields like orders.
$recent_orders = [];
try {
    $res = $conn->query("
        SELECT o.*, u.name as user_name 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC LIMIT 6
    ");
    if ($res) $recent_orders = $res->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {}
?>

<div class="dashboard-wrapper">
    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1 text-gradient">Dashboard Overview</h2>
            <div class="d-flex align-items-center gap-2 text-muted x-small">
                <i class="bi bi-calendar3"></i>
                <span><?php echo date('l, d F Y'); ?></span>
                <span class="opacity-50">|</span>
                <span id="liveClock" class="fw-bold text-primary">00:00:00</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="books/add_book.php" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Add Book
            </a>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="row g-4 mb-5">
        <!-- Total Sales -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card-premium primary border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="icon-box"><i class="bi bi-cash-stack"></i></div>
                        <div class="trend text-success"><i class="bi bi-arrow-up"></i> Integrated</div>
                    </div>
                    <h5 class="text-muted small mb-1">Total Revenue</h5>
                    <h2 class="fw-bold mb-0">रू <?php echo number_format($total_sales, 0); ?></h2>
                    <div class="mt-2 text-muted x-small">
                        POS: <?php echo number_format($pos_sales); ?> | 
                        Register: <?php echo number_format($book_sales); ?>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Purchases -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card-premium warning border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="icon-box"><i class="bi bi-bag-check"></i></div>
                        <div class="trend text-warning">Stock</div>
                    </div>
                    <h5 class="text-muted small mb-1">Total Purchases</h5>
                    <h2 class="fw-bold mb-0">रू <?php echo number_format($total_purchases, 0); ?></h2>
                    <div class="mt-2 text-muted x-small">
                        System: <?php echo number_format($sys_purchases); ?> | 
                        Register: <?php echo number_format($book_purchases); ?>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-warning" style="width: 45%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Books Count -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card-premium success border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="icon-box"><i class="bi bi-book"></i></div>
                        <div class="trend text-success">Library</div>
                    </div>
                    <h5 class="text-muted small mb-1">Active Books</h5>
                    <h2 class="fw-bold mb-0"><?php echo number_format($book_count); ?></h2>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-success" style="width: 60%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Count -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card-premium info border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="icon-box"><i class="bi bi-people"></i></div>
                        <div class="trend text-primary">Live</div>
                    </div>
                    <h5 class="text-muted small mb-1">Total Users</h5>
                    <h2 class="fw-bold mb-0"><?php echo number_format($stats['total_users']); ?></h2>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <div class="progress" style="height: 4px;">
                        <div class="progress-bar bg-info" style="width: 90%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Row -->
    <div class="row g-4">
        <!-- Left Column: Quick Actions & Chart -->
        <div class="col-xl-8">
            <!-- Quick Actions Grid -->
            <div class="card border-0 shadow-sm mb-4 bg-white">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold mb-0">Quick Management</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Primary Registers -->
                        <div class="col-md-3 col-6">
                            <a href="orders/bikri-entry-form.php" class="quick-nav-card text-dark border-light shadow-sm" style="background: #f8f9fa;">
                                <i class="bi bi-file-earmark-text text-primary"></i>
                                <span>बिक्री खाता (Register)</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="purchases/kharid-entry-form.php" class="quick-nav-card text-dark border-light shadow-sm" style="background: #f8f9fa;">
                                <i class="bi bi-basket text-success"></i>
                                <span>खरिद खाता (Register)</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="orders/bikri-history.php" class="quick-nav-card text-dark border-light shadow-sm" style="background: #f8f9fa;">
                                <i class="bi bi-clock-history text-secondary"></i>
                                <span>Sales History</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="purchases/kharid-history.php" class="quick-nav-card text-dark border-light shadow-sm" style="background: #f8f9fa;">
                                <i class="bi bi-archive text-secondary"></i>
                                <span>Purchase History</span>
                            </a>
                        </div>

                        <!-- System Modules -->
                        <div class="col-md-3 col-6">
                            <a href="stationery/items.php" class="quick-nav-card text-white bg-dark">
                                <i class="bi bi-box-seam"></i>
                                <span>Manage Products</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="books/add_book.php" class="quick-nav-card text-white bg-primary">
                                <i class="bi bi-plus-circle"></i>
                                <span>Add New Book</span>
                            </a>
                        </div>
                         <div class="col-md-3 col-6">
                            <a href="reports/sales-report.php" class="quick-nav-card text-white bg-info">
                                <i class="bi bi-graph-up"></i>
                                <span>Reports</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Chart -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold mb-0">Combined Revenue Analysis</h6>
                    <small class="text-muted">System Sales + Manual Register Entries (Last 7 Days)</small>
                </div>
                <div class="card-body pt-0">
                    <canvas id="salesChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Column: Recent Activity & Alerts -->
        <div class="col-xl-4">
             <!-- Stock Alerts -->
             <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Low Stock Alert</h6>
                </div>
                <div class="card-body pt-0">
                    <div class="vstack gap-2">
                        <?php foreach ($low_stock_items as $item): ?>
                            <div class="stock-item-alert d-flex align-items-center gap-3 p-2 rounded bg-light border">
                                <img src="../assets/images/products/<?php echo $item['image_url'] ?: 'default.jpg'; ?>" alt="" 
                                     class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h6 class="mb-0 small fw-bold text-truncate"><?php echo htmlspecialchars($item['item_name']); ?></h6>
                                    <small class="text-danger fw-bold"><?php echo $item['stock']; ?> units left</small>
                                </div>
                                <a href="stationery/edit-item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-secondary px-2 py-0"><i class="bi bi-arrow-right"></i></a>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($low_stock_items)): ?>
                            <div class="text-center py-3 text-muted x-small">Inventory levels look good!</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent System Orders -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Recent Orders</h6>
                    <small><a href="orders/orders.php" class="text-decoration-none">View All</a></small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 custom-table">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3 p-2">Order</th>
                                    <th class="p-2">Status</th>
                                    <th class="p-2 text-end pe-3">Amt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td class="ps-3 p-2">
                                            <div class="fw-bold x-small text-dark">#<?php echo $order['id']; ?></div>
                                            <div class="x-small text-muted"><?php echo htmlspecialchars($order['user_name'] ?? 'Guest'); ?></div>
                                        </td>
                                        <td class="p-2">
                                            <?php
                                            $st_color = match($order['status']) {
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'delivered' => 'success',
                                                'cancelled' => 'danger',
                                                default => 'secondary'
                                            };
                                            ?>
                                            <span class="badge bg-<?php echo $st_color; ?> bg-opacity-10 text-<?php echo $st_color; ?> rounded-pill x-small">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td class="p-2 text-end pe-3 small fw-bold">
                                            <?php echo number_format($order['total_amount']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Total Revenue (रू)',
                data: <?php echo json_encode($totals); ?>,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#6366f1',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }, // Hide legend for cleaner look
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5], color: 'rgba(0,0,0,0.05)' },
                    ticks: { callback: function(value) { return 'रू ' + value; }, font: { size: 10 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10 } }
                }
            }
        }
    });

    // Live Clock
    setInterval(() => {
        document.getElementById('liveClock').textContent = new Date().toLocaleTimeString('en-US', { hour12: false });
    }, 1000);
});
</script>

<style>
    .dashboard-wrapper { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    
    .text-gradient {
        background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stat-card-premium {
        border-radius: 16px;
        transition: transform 0.2s;
    }
    .stat-card-premium:hover { transform: translateY(-3px); }
    
    .stat-card-premium .icon-box {
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
    }
    .stat-card-premium.primary .icon-box { background: rgba(99, 102, 241, 0.1); color: #6366f1; }
    .stat-card-premium.warning .icon-box { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .stat-card-premium.success .icon-box { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .stat-card-premium.info .icon-box { background: rgba(14, 165, 233, 0.1); color: #0ea5e9; }

    .quick-nav-card {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 1.5rem 0.5rem; border-radius: 12px;
        text-decoration: none !important;
        transition: all 0.2s;
        height: 100%;
    }
    .quick-nav-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important; }
    .quick-nav-card i { font-size: 1.5rem; margin-bottom: 0.5rem; }
    .quick-nav-card span { font-size: 0.8rem; font-weight: 600; text-align: center; }

    .custom-table th { font-weight: 600; font-size: 0.8rem; text-transform: uppercase; color: #64748b; }
    .x-small { font-size: 0.75rem; }
</style>

<?php require_once 'includes/footer.php'; ?>
