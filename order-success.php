<?php
/**
 * Hamro Pustak - Order Success
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';

require_login();

$order_id = (int)($_GET['order_id'] ?? 0);
$order_number = sanitize($conn, $_GET['order_number'] ?? '');
$user_id = get_current_user_id();

// Verify order belongs to user
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id")->fetch_assoc();

if (!$order) {
    header('Location: index.php');
    exit;
}

require_once 'includes/header.php';
?>

<div class="success-page py-5 bg-light text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-5">
                    <div class="mb-4">
                        <div class="success-icon-wrapper mx-auto bg-success-subtle rounded-circle d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="bi bi-check-lg text-success display-3"></i>
                        </div>
                    </div>
                    
                    <h1 class="fw-bold mb-3">Thank You!</h1>
                    <p class="text-muted fs-5 mb-4">Your order has been placed successfully. Our team will contact you shortly for delivery confirmation.</p>
                    
                    <div class="order-info-box bg-light rounded-4 p-4 mb-5">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small text-uppercase">Order Number</span>
                            <span class="fw-bold text-primary">#<?php echo htmlspecialchars($order['order_number']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small text-uppercase">Date</span>
                            <span class="fw-bold"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small text-uppercase">Total Amount</span>
                            <span class="fw-bold">NPR <?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-3">
                        <a href="order-detail.php?id=<?php echo $order_id; ?>" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">
                            Track My Order
                        </a>
                        <a href="products.php" class="btn btn-outline-secondary rounded-pill fw-bold">
                            Continue Shopping
                        </a>
                    </div>
                    
                    <div class="mt-5 border-top pt-4">
                        <p class="small text-muted mb-0">Need help? WhatsApp us at</p>
                        <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>" class="text-success text-decoration-none fw-bold">
                            <i class="bi bi-whatsapp"></i> +<?php echo SHOP_WHATSAPP_NUMBER; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.success-icon-wrapper {
    animation: scaleUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes scaleUp {
    from { transform: scale(0); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.order-info-box {
    border: 1px dashed #dee2e6;
}
</style>

<?php require_once 'includes/footer.php'; ?>
