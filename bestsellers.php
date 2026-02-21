<?php
/**
 * Hamro Pustak - Bestsellers Page
 * Shows bestseller books and stationery items
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/Book.php';

$page_title = "Bestsellers";

// Fetch bestseller books
$bookModel = new BookModel();
$bestseller_books = $bookModel->getAllBooks(['is_best_seller' => 1, 'limit' => 10]);

// Fetch featured items (bestsellers)
$bestseller_items = get_items_with_filters($conn, ['featured' => 1], 5);

// Fetch most expensive books
$premium_books = $bookModel->getAllBooks(['order_by' => 'b.price', 'order_dir' => 'DESC', 'limit' => 5]);

// Fetch most expensive items
$premium_items = get_items_with_filters($conn, ['sort' => 'price_high'], 5);

require_once 'includes/header.php';
?>

<div class="bestsellers-page py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="text-center mb-5">
                    <h1 class="display-4 fw-bold text-primary">Bestsellers</h1>
                    <p class="lead text-muted">Our most popular and highly-rated products</p>
                </div>
            </div>
        </div>

        <!-- Bestseller Books Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-4">Bestseller Books</h2>
                <?php if (empty($bestseller_books)): ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No bestseller books available at the moment.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($bestseller_books as $book): ?>
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card position-relative">
                                    <div class="position-absolute top-0 start-0 m-2 z-1">
                                        <span class="badge bg-warning text-dark fw-bold">Bestseller</span>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-2 z-2">
                                        <button class="btn btn-white btn-sm rounded-circle shadow-sm wishlist-btn" data-id="<?php echo $book['id']; ?>" data-type="book">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    </div>
                                    <a href="product-detail.php?id=<?php echo $book['id']; ?>&type=book" class="text-decoration-none stretched-link">
                                        <div class="product-img-wrapper p-3 bg-white d-flex align-items-center justify-content-center" style="height: 150px;">
                                            <img src="assets/images/books/<?php echo $book['cover_image'] ?: 'default.jpg'; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($book['title']); ?>" style="max-height: 100%; object-fit: contain;">
                                        </div>
                                    </a>
                                    <div class="card-body p-3">
                                        <div class="small text-primary mb-1 fw-bold"><?php echo htmlspecialchars($book['category_name']); ?></div>
                                        <h6 class="fw-bold mb-2 text-dark line-clamp-2" style="height: 2.4rem;">
                                            <a href="product-detail.php?id=<?php echo $book['id']; ?>&type=book" class="text-decoration-none text-dark">
                                                <?php echo htmlspecialchars($book['title']); ?>
                                            </a>
                                        </h6>
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="fs-6 fw-bold text-danger">NPR <?php echo number_format($book['discount_price'] > 0 ? $book['discount_price'] : $book['price'], 2); ?></span>
                                            <?php if ($book['discount_price'] > 0): ?>
                                                <del class="text-muted small">NPR <?php echo number_format($book['price'], 2); ?></del>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-light btn-sm rounded-pill fw-bold quick-view-btn position-relative z-2" data-id="<?php echo $book['id']; ?>" data-type="book">
                                                <i class="bi bi-eye"></i> Quick View
                                            </button>
                                            <a href="product-detail.php?id=<?php echo $book['id']; ?>&type=book" class="btn btn-outline-dark btn-sm rounded-pill fw-bold position-relative z-2">View Details</a>
                                            <button class="btn btn-success btn-sm rounded-pill fw-bold position-relative z-2" onclick="buyViaWhatsApp(<?php echo htmlspecialchars(json_encode([
                                                'id' => $book['id'],
                                                'type' => 'book',
                                                'name' => $book['title'],
                                                'final_price' => $book['discount_price'] > 0 ? $book['discount_price'] : $book['price'],
                                                'image' => 'assets/images/books/' . ($book['cover_image'] ?: 'default.jpg')
                                            ])); ?>)">
                                                <i class="bi bi-whatsapp"></i> अर्डर गर्नुहोस्
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Bestseller Items Section -->
        <div class="row">
            <div class="col-12">
                <h2 class="fw-bold mb-4">Bestseller Stationery Items</h2>
                <?php if (empty($bestseller_items)): ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No bestseller stationery items available at the moment.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($bestseller_items as $item): ?>
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card position-relative">
                                    <div class="position-absolute top-0 start-0 m-2 z-1">
                                        <span class="badge bg-warning text-dark fw-bold">Bestseller</span>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-2 z-2">
                                        <button class="btn btn-white btn-sm rounded-circle shadow-sm wishlist-btn" data-id="<?php echo $item['id']; ?>" data-type="item">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    </div>
                                    <a href="product-detail.php?id=<?php echo $item['id']; ?>&type=item" class="text-decoration-none stretched-link">
                                        <div class="product-img-wrapper p-3 bg-white d-flex align-items-center justify-content-center" style="height: 150px;">
                                            <img src="assets/images/products/<?php echo $item['image_url'] ?: 'default.jpg'; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($item['item_name']); ?>" style="max-height: 100%; object-fit: contain;">
                                        </div>
                                    </a>
                                    <div class="card-body p-3">
                                        <div class="small text-primary mb-1 fw-bold"><?php echo htmlspecialchars($item['category_name']); ?></div>
                                        <h6 class="fw-bold mb-2 text-dark line-clamp-2" style="height: 2.4rem;">
                                            <a href="product-detail.php?id=<?php echo $item['id']; ?>&type=item" class="text-decoration-none text-dark">
                                                <?php echo htmlspecialchars($item['item_name']); ?>
                                            </a>
                                        </h6>
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="fs-6 fw-bold text-danger">NPR <?php echo number_format($item['final_price'], 2); ?></span>
                                            <?php if ($item['discount_price'] > 0): ?>
                                                <del class="text-muted small">NPR <?php echo number_format($item['price'], 2); ?></del>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-light btn-sm rounded-pill fw-bold quick-view-btn position-relative z-2" data-id="<?php echo $item['id']; ?>" data-type="item">
                                                <i class="bi bi-eye"></i> Quick View
                                            </button>
                                            <a href="product-detail.php?id=<?php echo $item['id']; ?>&type=item" class="btn btn-outline-dark btn-sm rounded-pill fw-bold position-relative z-2">View Details</a>
                                            <button class="btn btn-success btn-sm rounded-pill fw-bold position-relative z-2" onclick="buyViaWhatsApp(<?php echo htmlspecialchars(json_encode([
                                                'id' => $item['id'],
                                                'type' => 'item',
                                                'name' => $item['item_name'],
                                                'final_price' => $item['final_price'],
                                                'image' => 'assets/images/products/' . ($item['image_url'] ?: 'default.jpg')
                                            ])); ?>)">
                                                <i class="bi bi-whatsapp"></i> अर्डर गर्नुहोस्
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Premium Books Section -->
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-4">Premium Books</h2>
                <?php if (empty($premium_books)): ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No premium books available at the moment.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($premium_books as $book): ?>
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card position-relative">
                                    <div class="position-absolute top-0 start-0 m-2 z-1">
                                        <span class="badge bg-danger text-white fw-bold">Premium</span>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-2 z-2">
                                        <button class="btn btn-white btn-sm rounded-circle shadow-sm wishlist-btn" data-id="<?php echo $book['id']; ?>" data-type="book">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    </div>
                                    <a href="product-detail.php?id=<?php echo $book['id']; ?>&type=book" class="text-decoration-none stretched-link">
                                        <div class="product-img-wrapper p-3 bg-white d-flex align-items-center justify-content-center" style="height: 150px;">
                                            <img src="assets/images/books/<?php echo $book['cover_image'] ?: 'default.jpg'; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($book['title']); ?>" style="max-height: 100%; object-fit: contain;">
                                        </div>
                                    </a>
                                    <div class="card-body p-3">
                                        <div class="small text-primary mb-1 fw-bold"><?php echo htmlspecialchars($book['category_name']); ?></div>
                                        <h6 class="fw-bold mb-2 text-dark line-clamp-2" style="height: 2.4rem;">
                                            <a href="product-detail.php?id=<?php echo $book['id']; ?>&type=book" class="text-decoration-none text-dark">
                                                <?php echo htmlspecialchars($book['title']); ?>
                                            </a>
                                        </h6>
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="fs-6 fw-bold text-danger">NPR <?php echo number_format($book['discount_price'] > 0 ? $book['discount_price'] : $book['price'], 2); ?></span>
                                            <?php if ($book['discount_price'] > 0): ?>
                                                <del class="text-muted small">NPR <?php echo number_format($book['price'], 2); ?></del>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-light btn-sm rounded-pill fw-bold quick-view-btn position-relative z-2" data-id="<?php echo $book['id']; ?>" data-type="book">
                                                <i class="bi bi-eye"></i> Quick View
                                            </button>
                                            <a href="product-detail.php?id=<?php echo $book['id']; ?>&type=book" class="btn btn-outline-dark btn-sm rounded-pill fw-bold position-relative z-2">View Details</a>
                                            <button class="btn btn-success btn-sm rounded-pill fw-bold position-relative z-2" onclick="buyViaWhatsApp(<?php echo htmlspecialchars(json_encode([
                                                'id' => $book['id'],
                                                'type' => 'book',
                                                'name' => $book['title'],
                                                'final_price' => $book['discount_price'] > 0 ? $book['discount_price'] : $book['price'],
                                                'image' => 'assets/images/books/' . ($book['cover_image'] ?: 'default.jpg')
                                            ])); ?>)">
                                                <i class="bi bi-whatsapp"></i> अर्डर गर्नुहोस्
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Premium Items Section -->
        <div class="row">
            <div class="col-12">
                <h2 class="fw-bold mb-4">Premium Stationery Items</h2>
                <?php if (empty($premium_items)): ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No premium stationery items available at the moment.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($premium_items as $item): ?>
                            <div class="col-6 col-md-4 col-lg-2">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card position-relative">
                                    <div class="position-absolute top-0 start-0 m-2 z-1">
                                        <span class="badge bg-danger text-white fw-bold">Premium</span>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-2 z-2">
                                        <button class="btn btn-white btn-sm rounded-circle shadow-sm wishlist-btn" data-id="<?php echo $item['id']; ?>" data-type="item">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    </div>
                                    <a href="product-detail.php?id=<?php echo $item['id']; ?>&type=item" class="text-decoration-none stretched-link">
                                        <div class="product-img-wrapper p-3 bg-white d-flex align-items-center justify-content-center" style="height: 150px;">
                                            <img src="assets/images/products/<?php echo $item['image_url'] ?: 'default.jpg'; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($item['item_name']); ?>" style="max-height: 100%; object-fit: contain;">
                                        </div>
                                    </a>
                                    <div class="card-body p-3">
                                        <div class="small text-primary mb-1 fw-bold"><?php echo htmlspecialchars($item['category_name']); ?></div>
                                        <h6 class="fw-bold mb-2 text-dark line-clamp-2" style="height: 2.4rem;">
                                            <a href="product-detail.php?id=<?php echo $item['id']; ?>&type=item" class="text-decoration-none text-dark">
                                                <?php echo htmlspecialchars($item['item_name']); ?>
                                            </a>
                                        </h6>
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="fs-6 fw-bold text-danger">NPR <?php echo number_format($item['final_price'], 2); ?></span>
                                            <?php if ($item['discount_price'] > 0): ?>
                                                <del class="text-muted small">NPR <?php echo number_format($item['price'], 2); ?></del>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-light btn-sm rounded-pill fw-bold quick-view-btn position-relative z-2" data-id="<?php echo $item['id']; ?>" data-type="item">
                                                <i class="bi bi-eye"></i> Quick View
                                            </button>
                                            <a href="product-detail.php?id=<?php echo $item['id']; ?>&type=item" class="btn btn-outline-dark btn-sm rounded-pill fw-bold position-relative z-2">View Details</a>
                                            <button class="btn btn-success btn-sm rounded-pill fw-bold position-relative z-2" onclick="buyViaWhatsApp(<?php echo htmlspecialchars(json_encode([
                                                'id' => $item['id'],
                                                'type' => 'item',
                                                'name' => $item['item_name'],
                                                'final_price' => $item['final_price'],
                                                'image' => 'assets/images/products/' . ($item['image_url'] ?: 'default.jpg')
                                            ])); ?>)">
                                                <i class="bi bi-whatsapp"></i> अर्डर गर्नुहोस्
                                            </button>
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

<script>
function buyViaWhatsApp(product) {
    const fullImageUrl = `${window.location.origin}/${product.image}`;
    const msg = `नमस्ते! म यो उत्पादन किन्न चाहन्छु:\n\n` +
                `📦 सामान: ${product.name}\n` +
                `🆔 आईडी: ${product.id}\n` +
                `💰 मूल्य: NPR ${parseFloat(product.final_price).toLocaleString()}\n` +
                `🖼️ फोटो: ${fullImageUrl}\n` +
                `🔗 लिङ्क: ${window.location.origin}/product-detail.php?id=${product.id}&type=${product.type}\n\n` +
                `कृपया मलाई थप जानकारी दिनुहोला।`;

    window.open(`https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>?text=${encodeURIComponent(msg)}`, '_blank');
}

document.querySelectorAll('.wishlist-btn').forEach(btn => {
    btn.addEventListener('click', async (e) => {
        e.preventDefault();

        const itemId = btn.getAttribute('data-id');
        const type = btn.getAttribute('data-type');
        const icon = btn.querySelector('i');

        try {
            const response = await fetch(`api/wishlist.php?action=toggle&item_id=${itemId}&type=${type}`);
            const data = await response.json();

            if (data.success) {
                if (data.in_wishlist) {
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill', 'text-danger');
                } else {
                    icon.classList.remove('bi-heart-fill', 'text-danger');
                    icon.classList.add('bi-heart');
                }
                // Optional: Show a toast or message
                console.log(data.message);
            } else {
                showToast(data.message || 'Error updating wishlist', 'error');
            }
        } catch (error) {
            console.error('Wishlist error:', error);
            showToast('Error updating wishlist', 'error');
        }
    });
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.product-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
</style>

<?php require_once 'includes/footer.php'; ?>