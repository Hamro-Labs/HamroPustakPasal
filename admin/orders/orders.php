<?php
// admin/orders.php - Order Management
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();
require_once '../includes/header.php';

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


// Handle POST request to update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        $_SESSION['error'] = "CSRF token validation failed.";
        header("Location: orders.php");
        exit;
    }

    $id = (int)$_POST['order_id'];
    $status = trim($_POST['status']);
    $allowed_status = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    $tracking = isset($_POST['tracking_number']) ? trim($_POST['tracking_number']) : '';
    
    if (in_array($status, $allowed_status)) {
        if (update_order_status($conn, $id, $status, $tracking)) {
            $_SESSION['success'] = "Order status updated successfully.";
            
            // Send notification to user if available
            // This would require additional logic based on your notification system
            
        } else {
            $_SESSION['error'] = "Failed to update order status.";
        }
        header("Location: orders.php");
        exit;
    } else {
        $_SESSION['error'] = "Invalid order status.";
        header("Location: orders.php");
        exit;
    }
}

// Get orders with pagination and filtering
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$query = "SELECT SQL_CALC_FOUND_ROWS o.*, 
                 u.name as user_name, 
                 u.email, 
                 u.phone,
                 COUNT(oi.id) as item_count
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          LEFT JOIN order_items oi ON o.id = oi.order_id";

$where_clauses = [];
$params = [];
$types = '';

if ($status_filter && in_array($status_filter, ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])) {
    $where_clauses[] = "o.status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if (!empty($where_clauses)) {
    $query .= " WHERE " . implode(" AND ", $where_clauses);
}

$query .= " GROUP BY o.id ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= 'ii';

$stmt = $conn->prepare($query);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $orders_result = $stmt->get_result();
    $orders = $orders_result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    // Get total count
    $total_result = $conn->query("SELECT FOUND_ROWS() as total");
    $total_row = $total_result->fetch_assoc();
    $total_orders = $total_row['total'];
    $total_pages = ceil($total_orders / $limit);
} else {
    $_SESSION['error'] = "Database query failed: " . $conn->error;
    $orders = [];
    $total_orders = 0;
    $total_pages = 1;
}
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-cart-check me-2 text-primary"></i>
                Orders Management
            </h5>
            <div class="text-muted small">
                <span class="badge bg-light text-dark border">Total: <?php echo count($orders); ?></span>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">
                            <div class="d-flex align-items-center">
                                <span>Order ID</span>
                                <button class="btn btn-sm btn-link text-muted p-0 ms-1" title="Filter">
                                    <i class="bi bi-filter"></i>
                                </button>
                            </div>
                        </th>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>
                            <div class="d-flex align-items-center">
                                <span>Date</span>
                                <button class="btn btn-sm btn-link text-muted p-0 ms-1" title="Sort">
                                    <i class="bi bi-arrow-down-up"></i>
                                </button>
                            </div>
                        </th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <div class="py-5">
                                    <i class="bi bi-cart-x" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-3 mb-2 fs-5">No orders found</p>
                                    <p class="text-muted small">Orders will appear here once placed by customers.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr class="position-relative">
                                <td class="ps-4">
                                    <div class="d-flex flex-column">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-hash text-muted me-1 small"></i>
                                            <span class="fw-semibold"><?php echo $order['id']; ?></span>
                                        </div>
                                        <small class="text-muted"><?php echo htmlspecialchars($order['order_number']); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-start">
                                        <div class="me-3">
                                            <div class="avatar-placeholder bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                <i class="bi bi-person text-muted"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?php echo htmlspecialchars($order['user_name'] ?? 'Guest'); ?></div>
                                            <small class="text-muted text-truncate d-block" style="max-width: 180px;" title="<?php echo htmlspecialchars($order['email']); ?>">
                                                <?php echo htmlspecialchars($order['email']); ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-telephone text-muted me-2 small"></i>
                                        <span class="<?php echo empty($order['phone']) ? 'text-muted fst-italic' : ''; ?>">
                                            <?php echo htmlspecialchars($order['phone'] ?? 'Not provided'); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-success">
                                        NPR <?php echo number_format($order['total_amount'], 2); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php
                                    $status_colors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'primary',
                                        'processing' => 'info',
                                        'shipped' => 'secondary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $status_icons = [
                                        'pending' => 'clock',
                                        'confirmed' => 'check-circle',
                                        'processing' => 'gear',
                                        'shipped' => 'truck',
                                        'delivered' => 'check-circle-fill',
                                        'cancelled' => 'x-circle'
                                    ];
                                    $color = $status_colors[$order['status']] ?? 'secondary';
                                    $icon = $status_icons[$order['status']] ?? 'circle';
                                    ?>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-<?php echo $color; ?>-subtle text-<?php echo $color; ?> border border-<?php echo $color; ?>-subtle rounded-pill d-inline-flex align-items-center">
                                            <i class="bi bi-<?php echo $icon; ?> me-1 small"></i>
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium small">
                                            <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                        </span>
                                        <small class="text-muted">
                                            <?php echo date('h:i A', strtotime($order['created_at'])); ?>
                                        </small>
                                    </div>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle d-flex align-items-center" 
                                                type="button" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Update
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 220px;">
                                            <li><h6 class="dropdown-header fw-semibold text-uppercase small">Change Status</h6></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <?php 
                                            $statuses = [
                                                'pending' => ['clock', 'warning', 'Pending confirmation'],
                                                'confirmed' => ['check-circle', 'primary', 'Order confirmed'],
                                                'processing' => ['gear', 'info', 'Processing order'],
                                                'shipped' => ['truck', 'secondary', 'Order shipped'],
                                                'delivered' => ['check-circle', 'success', 'Order delivered'],
                                                'cancelled' => ['x-circle', 'danger', 'Order cancelled']
                                            ];
                                            foreach($statuses as $st => $info): 
                                            ?>
                                            <li>
                                                <form action="orders.php" method="POST">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <input type="hidden" name="status" value="<?php echo $st; ?>">
                                                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                    <button type="submit" class="dropdown-item d-flex align-items-center py-2 <?php echo $order['status'] === $st ? 'active' : ''; ?>">
                                                        <div class="me-3">
                                                            <i class="bi bi-<?php echo $info[0]; ?> text-<?php echo $info[1]; ?>"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="fw-medium"><?php echo ucfirst($st); ?></div>
                                                            <div class="text-muted small"><?php echo $info[2]; ?></div>
                                                        </div>
                                                        <?php if ($order['status'] === $st): ?>
                                                            <i class="bi bi-check-lg text-primary ms-2"></i>
                                                        <?php endif; ?>
                                                    </button>
                                                </form>
                                            </li>
                                            <?php endforeach; ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item d-flex align-items-center py-2" 
                                                   href="order_details.php?id=<?php echo $order['id']; ?>">
                                                    <i class="bi bi-eye text-muted me-3"></i>
                                                    View Details
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <tr class="border-bottom">
                                <td colspan="7" class="p-0">
                                    <div class="border-top"></div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (!empty($orders)): ?>
            
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
