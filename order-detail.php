<?php
/**
 * Hamro Pustak - Order Details
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';

require_login();

$order_id = (int)($_GET['id'] ?? 0);
$user_id = get_current_user_id();

// Verify order belongs to user or user is admin
$order = get_order_by_id($conn, $order_id, (is_admin() ? 0 : $user_id));

if (!$order) {
    header('Location: orders.php');
    exit;
}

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

<div class="order-detail-page py-5 bg-light">
    <div class="container">
        <!-- Back Link -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="orders.php" class="text-decoration-none">My Orders</a></li>
                <li class="breadcrumb-item active">#<?php echo htmlspecialchars($order['order_number']); ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Left Column: Items & Details -->
            <div class="col-lg-8">
                <!-- Order Status Header -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <h1 class="h4 fw-bold mb-1">Order #<?php echo htmlspecialchars($order['order_number']); ?></h1>
                                <p class="text-muted small mb-0">Placed on <?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></p>
                            </div>
                            <div class="badge border px-3 py-2 rounded-pill <?php echo get_status_class($order['status']); ?>">
                                <i class="bi bi-dot fs-4 align-middle"></i>
                                <?php echo ucfirst($order['status']); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Items -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="fw-bold mb-0">Order Items</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="bg-light small text-uppercase text-muted">
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>Price</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="pe-4 text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order['items'] as $item): 
                                        // Try to find image
                                        $item_id = $item['item_id'];
                                        $item_type = $item['item_type'] ?? 'item';
                                        $img_src = 'assets/images/default.jpg';
                                        
                                        if ($item_type === 'book') {
                                            $book = $conn->query("SELECT cover_image FROM books WHERE id = $item_id")->fetch_assoc();
                                            if ($book && $book['cover_image']) $img_src = 'assets/images/books/' . $book['cover_image'];
                                        } else {
                                            $prod = $conn->query("SELECT image_url FROM items WHERE id = $item_id")->fetch_assoc();
                                            if ($prod && $prod['image_url']) $img_src = 'assets/images/products/' . $prod['image_url'];
                                        }
                                    ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <a href="product-detail.php?id=<?php echo $item_id; ?>&type=<?php echo $item_type; ?>">
                                                        <img src="<?php echo $img_src; ?>" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: contain; background: #fff;">
                                                    </a>
                                                    <div>
                                                        <div class="fw-bold small">
                                                            <a href="product-detail.php?id=<?php echo $item_id; ?>&type=<?php echo $item_type; ?>" class="text-reset text-decoration-none">
                                                                <?php echo htmlspecialchars($item['item_name']); ?>
                                                            </a>
                                                        </div>
                                                        <div class="text-muted small"><?php echo htmlspecialchars($item['sku']); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="small text-muted">NPR <?php echo number_format($item['unit_price'], 2); ?></td>
                                            <td class="text-center fw-medium"><?php echo $item['quantity']; ?></td>
                                            <td class="pe-4 text-end fw-bold">NPR <?php echo number_format($item['total_price'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white p-4 border-top-0">
                        <div class="row justify-content-end">
                            <div class="col-md-5">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span>NPR <?php echo number_format($order['subtotal'], 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Shipping</span>
                                    <span class="text-success">FREE</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">Total</span>
                                    <span class="fw-bold fs-5 text-primary">NPR <?php echo number_format($order['total_amount'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Shipping & Payment -->
            <div class="col-lg-4">
                <!-- Shipping Info -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-truck me-2 text-primary"></i> Shipping Address</h5>
                        <div class="shipping-details">
                            <div class="fw-bold mb-1"><?php echo htmlspecialchars($order['shipping_name']); ?></div>
                            <div class="mb-2"><i class="bi bi-telephone small me-2"></i> <?php echo htmlspecialchars($order['shipping_phone']); ?></div>
                            <div class="text-muted small">
                                <i class="bi bi-geo-alt small me-2"></i>
                                <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                            </div>
                            <?php if ($order['delivery_notes']): ?>
                                <div class="mt-3 p-2 bg-light rounded small text-muted">
                                    <strong>Notes:</strong> <?php echo htmlspecialchars($order['delivery_notes']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-credit-card me-2 text-primary"></i> Payment</h5>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Method:</span>
                            <span class="fw-bold small"><?php echo strtoupper($order['payment_method']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Status:</span>
                            <span class="badge <?php echo $order['payment_status'] === 'paid' ? 'bg-success' : 'bg-warning text-dark'; ?> rounded-pill">
                                <?php echo ucfirst($order['payment_status']); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-grid gap-2">
                    <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>?text=Hello! I'm inquiring about my Order #<?php echo $order['order_number']; ?>" target="_blank" class="btn btn-success rounded-pill fw-bold">
                        <i class="bi bi-whatsapp me-2"></i> Chat with Seller
                    </a>
                    <?php if ($order['status'] === 'pending'): ?>
                        <button class="btn btn-outline-danger rounded-pill fw-bold" onclick="cancelOrder(<?php echo $order_id; ?>)">
                            Cancel Order
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
async function cancelOrder(orderId) {
    if (!confirm('Are you sure you want to cancel this order?')) return;
    
    try {
        const formData = new FormData();
        formData.append('order_id', orderId);
        
        const response = await fetch('api/orders.php?action=cancel', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showToast('Order cancelled successfully.', 'success');
            location.reload();
        } else {
            showToast(result.message || 'Failed to cancel order.', 'error');
        }
    } catch (error) {
        console.error('Cancel order error:', error);
        showToast('An error occurred.', 'error');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
