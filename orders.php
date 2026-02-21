<?php
/**
 * Hamro Pustak - User Orders
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';

require_login();

$user_id = get_current_user_id();
$orders = get_user_orders($conn, $user_id);

require_once 'includes/header.php';

function get_status_class($status) {
    return [
        'pending' => 'bg-warning-subtle text-warning-emphasis border-warning',
        'confirmed' => 'bg-info-subtle text-info-emphasis border-info',
        'processing' => 'bg-primary-subtle text-primary-emphasis border-primary',
        'shipped' => 'bg-info-subtle text-info-emphasis border-info',
        'delivered' => 'bg-success-subtle text-success-emphasis border-success',
        'cancelled' => 'bg-danger-subtle text-danger-emphasis border-danger'
    ][$status] ?? 'bg-secondary-subtle text-secondary-emphasis border-secondary';
}
?>

<div class="orders-page py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-primary py-4 text-center">
                        <div class="profile-avatar-wrapper mx-auto mb-3 text-white">
                            <i class="bi bi-box-seam display-1 opacity-75"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-0">My Orders</h4>
                        <p class="text-white-50 small mb-0">Manage and track your purchases</p>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="profile.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-person fs-5"></i> My Profile
                            </a>
                            <a href="orders.php" class="list-group-item list-group-item-action active py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-box-seam fs-5"></i> My Orders
                            </a>
                            <a href="wishlist.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-heart fs-5"></i> Wishlist
                            </a>
                            <a href="logout.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3 text-danger">
                                <i class="bi bi-box-arrow-right fs-5"></i> Sign Out
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Order History</h2>

                <?php if (empty($orders)): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                        <div class="mb-4">
                            <i class="bi bi-box-seam display-1 text-muted opacity-25"></i>
                        </div>
                        <h4 class="fw-bold">No orders found</h4>
                        <p class="text-muted">You haven't placed any orders yet.</p>
                        <a href="products.php" class="btn btn-primary rounded-pill mt-3 px-5">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="order-list d-grid gap-3">
                        <?php foreach ($orders as $order): 
                            $status_class = get_status_class($order['status']);
                        ?>
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden order-card">
                                <div class="card-body p-0">
                                    <div class="p-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <div class="fw-bold text-primary mb-1">Order #<?php echo htmlspecialchars($order['order_number']); ?></div>
                                            <div class="small text-muted">Placed on <?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                                        </div>
                                        <div class="badge border px-3 py-2 rounded-pill <?php echo $status_class; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 bg-light-subtle d-flex justify-content-between align-items-center flex-wrap gap-3">
                                        <div class="d-flex gap-4">
                                            <div>
                                                <div class="small text-muted mb-1 uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">TOTAL AMOUNT</div>
                                                <div class="fw-bold">NPR <?php echo number_format($order['total_amount'], 2); ?></div>
                                            </div>
                                            <div>
                                                <div class="small text-muted mb-1 uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">ITEMS</div>
                                                <div class="fw-bold text-center">
                                                    <?php 
                                                    $cnt = $conn->query("SELECT COUNT(*) FROM order_items WHERE order_id = {$order['id']}")->fetch_row()[0];
                                                    echo $cnt;
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-white btn-sm px-3 rounded-pill border shadow-xs fw-bold">
                                                View Details
                                            </a>
                                            <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>?text=Re: Order #<?php echo $order['order_number']; ?>" target="_blank" class="btn btn-success btn-sm px-3 rounded-pill fw-bold">
                                                <i class="bi bi-whatsapp"></i> Chat
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.order-card {
    transition: transform 0.2s ease;
}
.order-card:hover {
    transform: translateX(5px);
}
.shadow-xs {
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
</style>

<?php require_once 'includes/footer.php'; ?>
