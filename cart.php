<?php
/**
 * Hamro Pustak - Shopping Cart
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';

$page_css = 'assets/css/cart.css';
require_once 'includes/header.php';
?>

<div class="cart-page py-5 bg-light">
    <div class="container">
        <h1 class="fw-bold mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-cart3 text-primary"></i> Your Shopping Cart
        </h1>

        <div class="row g-4">
            <!-- Cart Items Column -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-0" id="cart-container">
                        <!-- Items will be injected here via JS -->
                        <div class="p-5 text-center" id="cart-loading">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3 text-muted">Loading your treasures...</p>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white p-4 border-top-0 d-flex justify-content-between align-items-center">
                        <a href="products.php" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-arrow-left me-2"></i> Continue Shopping
                        </a>
                        <button class="btn btn-link text-danger text-decoration-none" id="clear-cart-btn">
                            <i class="bi bi-trash3 me-1"></i> Clear Cart
                        </button>
                    </div>
                </div>

                <!-- Empty State -->
                <div id="cart-empty" style="display: none;">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                        <div class="mb-4">
                            <i class="bi bi-cart-x display-1 text-muted opacity-25"></i>
                        </div>
                        <h2 class="fw-bold">Your cart is empty</h2>
                        <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet.<br>Explore our collection of books and stationery!</p>
                        <a href="products.php" class="btn btn-primary rounded-pill px-5 btn-lg">
                            Browse Collection
                        </a>
                    </div>
                </div>
            </div>

            <!-- Summary Column -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 120px; z-index: 100;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Order Summary</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal (<span id="summary-count">0</span> items)</span>
                            <span class="fw-bold">NPR <span id="summary-subtotal">0.00</span></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Shipping Fee</span>
                            <span class="text-success fw-bold">FREE</span>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fs-5 fw-bold">Total</span>
                            <span class="fs-4 fw-bold text-primary">NPR <span id="summary-total">0.00</span></span>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="checkout.php" class="btn btn-primary btn-lg rounded-pill fw-bold" id="checkout-btn">
                                Proceed to Checkout
                            </a>
                            <div class="text-center mt-2">
                                <small class="text-muted">
                                    <i class="bi bi-shield-check me-1"></i> Secure Payment Gurantee
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Extra Info -->
                <div class="card border-0 shadow-sm rounded-4 mt-4 bg-primary-subtle border-start border-primary border-4">
                    <div class="card-body p-3">
                        <div class="d-flex gap-3 align-items-center">
                            <i class="bi bi-truck fs-3 text-primary"></i>
                            <div>
                                <div class="fw-bold small">Fast Delivery</div>
                                <div class="small text-muted">Get your items delivered in Birgunj within 24 hours.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cartContainer = document.getElementById('cart-container');
    const emptyState = document.getElementById('cart-empty');
    const mainRow = document.querySelector('.cart-page .row');
    const loadingState = document.getElementById('cart-loading');
    
    // Summary elements
    const summaryCount = document.getElementById('summary-count');
    const summarySubtotal = document.getElementById('summary-subtotal');
    const summaryTotal = document.getElementById('summary-total');
    const checkoutBtn = document.getElementById('checkout-btn');

    const renderCart = () => {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        if (cart.length === 0) {
            cartContainer.innerHTML = '';
            mainRow.style.display = 'none';
            emptyState.style.display = 'block';
            return;
        }

        mainRow.style.display = 'flex';
        emptyState.style.display = 'none';
        
        let html = `
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 py-3">Product</th>
                            <th class="py-3">Price</th>
                            <th class="py-3 text-center">Quantity</th>
                            <th class="py-3">Subtotal</th>
                            <th class="pe-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        let subtotal = 0;
        let totalItems = 0;

        cart.forEach((item, index) => {
            const itemSubtotal = item.price * item.quantity;
            subtotal += itemSubtotal;
            totalItems += item.quantity;
            
            html += `
                <tr class="border-bottom">
                    <td class="ps-4 py-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="cart-img-wrapper">
                                <a href="product-detail.php?id=${item.id}&type=${item.type}">
                                    <img src="${item.image}" alt="${item.name}" class="rounded-3 shadow-sm" style="width: 70px; height: 70px; object-fit: contain; background: #fff;">
                                </a>
                            </div>
                            <div>
                                <div class="fw-bold mb-0 text-truncate" style="max-width: 250px;">
                                    <a href="product-detail.php?id=${item.id}&type=${item.type}" class="text-dark text-decoration-none hover-primary">${item.name}</a>
                                </div>
                                <div class="small text-muted">${item.category || 'General'}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 fw-medium text-muted">NPR ${parseFloat(item.price).toFixed(2)}</td>
                    <td class="py-4">
                        <div class="input-group input-group-sm mx-auto shadow-sm rounded-pill overflow-hidden" style="width: 110px;">
                            <button class="btn btn-outline-secondary border-0 qty-btn" data-action="decrease" data-index="${index}">-</button>
                            <input type="text" class="form-control border-0 text-center fw-bold bg-white" value="${item.quantity}" readonly>
                            <button class="btn btn-outline-secondary border-0 qty-btn" data-action="increase" data-index="${index}">+</button>
                        </div>
                    </td>
                    <td class="py-4 fw-bold text-dark">NPR ${itemSubtotal.toFixed(2)}</td>
                    <td class="pe-4 py-4 text-end">
                        <button class="btn btn-light btn-sm text-danger rounded-circle shadow-sm remove-item" data-index="${index}">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        html += `
                    </tbody>
                </table>
            </div>
        `;

        cartContainer.innerHTML = html;
        loadingState.style.display = 'none';
        
        // Update summary
        summaryCount.textContent = totalItems;
        summarySubtotal.textContent = subtotal.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        summaryTotal.textContent = subtotal.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Add Event Listeners
        document.querySelectorAll('.qty-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                const index = btn.getAttribute('data-index');
                updateQuantity(index, action);
            });
        });

        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', () => {
                const index = btn.getAttribute('data-index');
                removeItem(index);
            });
        });
    };

    const updateQuantity = (index, action) => {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        if (action === 'increase') {
            cart[index].quantity++;
        } else if (action === 'decrease' && cart[index].quantity > 1) {
            cart[index].quantity--;
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
        window.dispatchEvent(new Event('cartUpdated')); // Update header count
    };

    const removeItem = (index) => {
        if (!confirm('Remove this item from your cart?')) return;
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
        window.dispatchEvent(new Event('cartUpdated')); // Update header count
    };

    document.getElementById('clear-cart-btn').addEventListener('click', () => {
        if (confirm('Are you sure you want to clear your entire cart?')) {
            localStorage.removeItem('cart');
            renderCart();
            window.dispatchEvent(new Event('cartUpdated'));
        }
    });

    renderCart();
});
</script>

<?php require_once 'includes/footer.php'; ?>
