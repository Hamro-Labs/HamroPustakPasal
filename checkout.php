<?php
/**
 * Hamro Pustak - Checkout Page
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Users must be logged in to checkout
require_login('login.php?redirect=checkout.php');

$user_id = get_current_user_id();
$user = get_user_by_id($conn, $user_id);

$page_css = 'assets/css/checkout.css';
require_once 'includes/header.php';
?>

<div class="checkout-page py-5 bg-light">
    <div class="container">
        <h1 class="fw-bold mb-4">Checkout</h1>

        <form id="checkout-form" method="POST" action="api/place_order.php">
            <div class="row g-4">
                <!-- Shipping Details Column -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="bi bi-geo-alt me-2 text-primary"></i> Shipping Information</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['phone'] ?? $user['phone_number']); ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Detailed Address</label>
                                    <textarea name="address" class="form-control rounded-3" rows="3" placeholder="Street, Ward No, landmarks..." required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Delivery Notes (Optional)</label>
                                    <textarea name="notes" class="form-control rounded-3" rows="2" placeholder="Any special instructions for the delivery person..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="bi bi-credit-card me-2 text-primary"></i> Payment Method</h5>
                            
                            <div class="payment-options d-grid gap-3">
                                <div class="payment-option border rounded-4 p-3 d-flex align-items-center gap-3 active">
                                    <input type="radio" name="payment_method" value="cash" id="pay-cash" checked>
                                    <label for="pay-cash" class="d-flex align-items-center gap-3 w-100 cursor-pointer">
                                        <div class="icon-box bg-success-subtle rounded-circle p-2">
                                            <i class="bi bi-cash-stack text-success fs-4"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">Cash on Delivery</div>
                                            <div class="small text-muted">Pay when you receive your items at your doorstep.</div>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="payment-option border rounded-4 p-3 d-flex align-items-center gap-3 opacity-50">
                                    <input type="radio" name="payment_method" value="esewa" id="pay-esewa" disabled>
                                    <label for="pay-esewa" class="d-flex align-items-center gap-3 w-100 cursor-not-allowed">
                                        <div class="icon-box bg-primary-subtle rounded-circle p-2">
                                            <i class="bi bi-wallet2 text-primary fs-4"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">eSewa / Khalti</div>
                                            <div class="small text-muted">Online payment coming soon!</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Column -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 120px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4 text-center">Your Order</h5>
                            
                            <div id="checkout-items" class="mb-4">
                                <!-- Items will be injected here via JS -->
                            </div>
                            
                            <div class="summary-details">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <span class="fw-bold">NPR <span id="checkout-subtotal">0.00</span></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Delivery Charge</span>
                                    <span class="text-success fw-bold">FREE</span>
                                </div>
                                <hr class="my-3">
                                <div class="d-flex justify-content-between mb-4">
                                    <span class="fs-5 fw-bold">Total</span>
                                    <span class="fs-4 fw-bold text-primary">NPR <span id="checkout-total">0.00</span></span>
                                </div>
                            </div>
                            
                            <!-- Cart Data Hidden Input -->
                            <input type="hidden" name="cart_data" id="cart-data-input">

                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm" id="place-order-btn">
                                <span class="btn-text">Place Order</span>
                                <div class="spinner-border spinner-border-sm ms-2 d-none" role="status"></div>
                            </button>
                            
                            <p class="text-center mt-3 small text-muted">
                                By clicking "Place Order", you agree to our <a href="terms.php" class="text-decoration-none">Terms & Conditions</a>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const checkoutItems = document.getElementById('checkout-items');
    const checkoutSubtotal = document.getElementById('checkout-subtotal');
    const checkoutTotal = document.getElementById('checkout-total');
    const cartDataInput = document.getElementById('cart-data-input');
    const checkoutForm = document.getElementById('checkout-form');
    const placeOrderBtn = document.getElementById('place-order-btn');

    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if (cart.length === 0) {
        window.location.href = 'cart.php';
        return;
    }

    // Set hidden input value for form submission
    cartDataInput.value = JSON.stringify(cart);

    let itemsHtml = '';
    let total = 0;

    cart.forEach(item => {
        const itemSubtotal = item.price * item.quantity;
        total += itemSubtotal;
        
        itemsHtml += `
            <div class="d-flex gap-3 mb-3 pb-3 border-bottom-dashed">
                <a href="product-detail.php?id=${item.id}&type=${item.type}">
                    <img src="${item.image}" class="rounded-2" style="width: 50px; height: 50px; object-fit: contain; background: #fff;">
                </a>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="fw-bold small text-truncate">
                        <a href="product-detail.php?id=${item.id}&type=${item.type}" class="text-reset text-decoration-none">
                            ${item.name}
                        </a>
                    </div>
                    <div class="small text-muted">Qty: ${item.quantity} × NPR ${item.price}</div>
                </div>
                <div class="fw-bold small">NPR ${itemSubtotal.toFixed(2)}</div>
            </div>
        `;
    });

    checkoutItems.innerHTML = itemsHtml;
    checkoutSubtotal.textContent = total.toLocaleString('en-NP', { minimumFractionDigits: 2 });
    checkoutTotal.textContent = total.toLocaleString('en-NP', { minimumFractionDigits: 2 });

    // Handle Form Submission
    checkoutForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // UI State
        placeOrderBtn.disabled = true;
        placeOrderBtn.querySelector('.btn-text').textContent = 'Processing...';
        placeOrderBtn.querySelector('.spinner-border').classList.remove('d-none');

        const formData = new FormData(checkoutForm);

        try {
            const response = await fetch('api/place_order.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                // Success! Clear cart and redirect
                localStorage.removeItem('cart');
                window.dispatchEvent(new Event('cartUpdated'));
                window.location.href = `order-success.php?order_id=${result.order_id}&order_number=${result.order_number}`;
            } else {
                showToast(result.message || 'Something went wrong. Please try again.', 'error');
                placeOrderBtn.disabled = false;
                placeOrderBtn.querySelector('.btn-text').textContent = 'Place Order';
                placeOrderBtn.querySelector('.spinner-border').classList.add('d-none');
            }
        } catch (error) {
            console.error('Checkout error:', error);
            showToast('A network error occurred. Please check your connection.', 'error');
            placeOrderBtn.disabled = false;
            placeOrderBtn.querySelector('.btn-text').textContent = 'Place Order';
            placeOrderBtn.querySelector('.spinner-border').classList.add('d-none');
        }
    });

    // Style payment options
    document.querySelectorAll('.payment-option input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('active'));
            radio.closest('.payment-option').classList.add('active');
        });
    });
});
</script>

<style>
.border-bottom-dashed {
    border-bottom: 1px dashed #dee2e6;
}
.payment-option.active {
    border-color: var(--bs-primary) !important;
    background-color: rgba(var(--bs-primary-rgb), 0.05);
}
.cursor-pointer {
    cursor: pointer;
}
.cursor-not-allowed {
    cursor: not-allowed;
}
</style>

<?php require_once 'includes/footer.php'; ?>
