<?php
/**
 * Hamro Pustak - Products Listing Page
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/Book.php';

$type = $_GET['type'] ?? 'all';
$category_param = $_GET['category'] ?? '';
$featured = isset($_GET['featured']) ? (int)$_GET['featured'] : 0;
$discounted = isset($_GET['discounted']) ? (int)$_GET['discounted'] : 0;
$new = isset($_GET['new']) ? (int)$_GET['new'] : 0;
$bestseller = isset($_GET['bestseller']) ? (int)$_GET['bestseller'] : 0;
$query = sanitize($conn, $_GET['q'] ?? '');

$page_title = "Shop";
if ($discounted) $page_title = "Today's Deals";
elseif ($new) $page_title = "New Arrivals";
elseif ($bestseller) $page_title = "Best Sellers";
elseif ($type === 'books') $page_title = "Books";
elseif ($type === 'items') $page_title = "Stationery";
if (!empty($category_param)) $page_title = ucfirst($category_param);

// Fetch Categories for Sidebar
$items_categories = get_categories($conn);
$bookModel = new BookModel();
$books_categories = $bookModel->getAllCategories();

// Fetch Products
$all_products = [];

// Handle Items (Stationery)
if ($type === 'all' || $type === 'items' || $type === 'stationery') {
    $item_filters = [
        'search' => $query,
        'featured' => ($featured || $bestseller),
        'discounted' => $discounted,
        'new' => $new
    ];
    // If category is specified, we need to handle it. 
    // If it's a stationery category name, we'd need its ID.
    // For simplicity, let's look for matching category name if param matches.
    if (!empty($category_param)) {
        foreach ($items_categories as $c) {
            if (strtolower($c['category_name']) === strtolower($category_param)) {
                $item_filters['category_id'] = $c['id'];
                break;
            }
        }
    }
    
    $items = get_items_with_filters($conn, $item_filters, 100);
    foreach ($items as $item) {
        $all_products[] = [
            'id' => $item['id'],
            'type' => 'item',
            'name' => $item['item_name'],
            'price' => $item['price'],
            'discount_price' => $item['discount_price'],
            'final_price' => $item['final_price'],
            'image' => 'assets/images/products/' . ($item['image_url'] ?: 'default.jpg'),
            'category' => $item['category_name'],
            'stock' => $item['stock']
        ];
    }
}

// Handle Books
if ($type === 'all' || $type === 'books' || $category_param === 'academic' || $category_param === 'fiction') {
    $book_options = [
        'search' => $query,
        'featured' => ($featured || $bestseller),
        'discounted' => $discounted,
        'new' => $new,
        'limit' => 100
    ];
    
    // Handle specific categories like 'academic', 'fiction'
    if ($category_param === 'academic') {
        // Find academic category ID
        foreach ($books_categories as $c) {
            if (strtolower($c['name']) === 'academic') {
                $book_options['category_id'] = $c['id'];
                break;
            }
        }
    } elseif ($category_param === 'fiction') {
        foreach ($books_categories as $c) {
            if (strtolower($c['name']) === 'fiction') {
                $book_options['category_id'] = $c['id'];
                break;
            }
        }
    } elseif (!empty($category_param)) {
         foreach ($books_categories as $c) {
            if (strtolower($c['name']) === strtolower($category_param)) {
                $book_options['category_id'] = $c['id'];
                break;
            }
        }
    }
    
    $books = $bookModel->getAllBooks($book_options);
    foreach ($books as $book) {
        $all_products[] = [
            'id' => $book['id'],
            'type' => 'book',
            'name' => $book['title'],
            'price' => $book['price'],
            'discount_price' => $book['discount_price'],
            'final_price' => $book['discount_price'] > 0 ? $book['discount_price'] : $book['price'],
            'image' => 'assets/images/books/' . ($book['cover_image'] ?: 'default.jpg'),
            'category' => $book['category_name'],
            'stock' => $book['stock']
        ];
    }
}

// Shuffle if mixed
if ($type === 'all') shuffle($all_products);

// Set Description based on Title
$page_description = "Browse our extensive collection of " . strtolower($page_title) . " at Hamro Pustak Pasal. Best prices for academic books, stationery, and novels in Nepal.";
if ($page_title === "Shop") {
    $page_description = "Shop online for books and stationery in Nepal. Hamro Pustak Pasal offers a wide range of academic resources and office supplies.";
}

require_once 'includes/header.php';
?>

<div class="products-page py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Filters</h5>
                    
                    <div class="filter-section mb-4">
                        <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Department</label>
                        <div class="d-grid gap-2">
                            <a href="products.php" class="btn btn-sm <?php echo $type === 'all' ? 'btn-primary' : 'btn-outline-secondary'; ?> rounded-pill text-start">All Departments</a>
                            <a href="products.php?type=books" class="btn btn-sm <?php echo $type === 'books' ? 'btn-primary' : 'btn-outline-secondary'; ?> rounded-pill text-start">Books</a>
                            <a href="products.php?type=items" class="btn btn-sm <?php echo $type === 'items' ? 'btn-primary' : 'btn-outline-secondary'; ?> rounded-pill text-start">Stationery</a>
                        </div>
                    </div>

                    <div class="filter-section mb-4">
                        <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Special Categories</label>
                        <div class="list-group list-group-flush small">
                            <a href="products.php?category=academic" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                                Academic Books <i class="bi bi-chevron-right tiny"></i>
                            </a>
                            <a href="products.php?category=fiction" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                                Fiction <i class="bi bi-chevron-right tiny"></i>
                            </a>
                            <a href="products.php?featured=1" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                                Featured <i class="bi bi-chevron-right tiny text-warning"></i>
                            </a>
                        </div>
                    </div>

                    <div class="filter-section">
                        <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Price Range</label>
                        <div class="d-flex gap-2">
                            <input type="number" class="form-control form-control-sm" placeholder="Min">
                            <input type="number" class="form-control form-control-sm" placeholder="Max">
                            <button class="btn btn-sm btn-dark"><i class="bi bi-arrow-right"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0"><?php echo $page_title; ?> <span class="text-muted fs-6 fw-normal">(<?php echo count($all_products); ?> items)</span></h2>
                    <div class="dropdown">
                        <button class="btn btn-white btn-sm shadow-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                            Sort by: Newest
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Price: Low to High</a></li>
                            <li><a class="dropdown-item" href="#">Price: High to Low</a></li>
                            <li><a class="dropdown-item" href="#">Name: A-Z</a></li>
                        </ul>
                    </div>
                </div>

                <?php if (empty($all_products)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-search display-1 text-muted opacity-25"></i>
                        <h4 class="mt-4">No products found</h4>
                        <p class="text-muted">Try adjusting your filters or search query.</p>
                        <a href="products.php" class="btn btn-primary rounded-pill mt-3">Clear All Filters</a>
                    </div>
                <?php else: ?>
                    <div class="row g-4" id="products-grid">
                        <?php foreach ($all_products as $product): ?>
                            <div class="col-6 col-md-4">
                                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card position-relative">
                                    <div class="position-absolute top-0 end-0 m-2 z-2">
                                        <button class="btn btn-white btn-sm rounded-circle shadow-sm wishlist-btn" data-id="<?php echo $product['id']; ?>" data-type="<?php echo $product['type']; ?>">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                    </div>
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>&type=<?php echo $product['type']; ?>" class="text-decoration-none stretched-link">
                                        <div class="product-img-wrapper p-3 bg-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                            <img src="<?php echo $product['image']; ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>" style="max-height: 100%; object-fit: contain;">
                                        </div>
                                    </a>
                                    <div class="card-body p-3">
                                        <div class="small text-primary mb-1 fw-bold"><?php echo htmlspecialchars($product['category']); ?></div>
                                        <h6 class="fw-bold mb-2 text-dark line-clamp-2" style="height: 2.4rem;">
                                            <a href="product-detail.php?id=<?php echo $product['id']; ?>&type=<?php echo $product['type']; ?>" class="text-decoration-none text-dark">
                                                <?php echo htmlspecialchars($product['name']); ?>
                                            </a>
                                        </h6>
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="fs-5 fw-bold text-danger">NPR <?php echo number_format($product['final_price'], 2); ?></span>
                                            <?php if ($product['discount_price'] > 0): ?>
                                                <del class="text-muted small">NPR <?php echo number_format($product['price'], 2); ?></del>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button class="btn btn-light btn-sm rounded-pill fw-bold quick-view-btn position-relative z-2" data-id="<?php echo $product['id']; ?>" data-type="<?php echo $product['type']; ?>">
                                                <i class="bi bi-eye"></i> Quick View
                                            </button>
                                            <a href="product-detail.php?id=<?php echo $product['id']; ?>&type=<?php echo $product['type']; ?>" class="btn btn-outline-dark btn-sm rounded-pill fw-bold position-relative z-2">View Details</a>
                                            <button class="btn btn-success btn-sm rounded-pill fw-bold position-relative z-2" onclick="buyViaWhatsApp(<?php echo htmlspecialchars(json_encode($product)); ?>)">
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
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        const icon = btn.querySelector('i');
        icon.classList.toggle('bi-heart');
        icon.classList.toggle('bi-heart-fill');
        icon.classList.toggle('text-danger');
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
.tiny {
    font-size: 0.6rem;
}
</style>

<?php require_once 'includes/footer.php'; ?>