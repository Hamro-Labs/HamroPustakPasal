<?php
/**
 * Hamro Pustak - Product Details
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/Book.php';

$id = (int)($_GET['id'] ?? 0);
$type = $_GET['type'] ?? 'item';

$product = null;
$related_products = [];

if ($type === 'book') {
    $bookModel = new BookModel();
    $product = $bookModel->getBookById($id);
    if ($product) {
        $product['name'] = $product['title'];
        $product['image'] = 'assets/images/books/' . ($product['cover_image'] ?: 'default.jpg');
        $product['final_price'] = $product['discount_price'] > 0 ? $product['discount_price'] : $product['price'];
        $product['has_discount'] = ($product['discount_price'] > 0 && $product['discount_price'] < $product['price']);
        
        $related_products = $bookModel->getRelatedBooks($product['category_id'], $id, 4);
    }
} else {
    $product = get_item_by_id($conn, $id);
    if ($product) {
        $product['name'] = $product['item_name'];
        $product['image'] = 'assets/images/products/' . ($product['image_url'] ?: 'default.jpg');
        // final_price is already calculated in get_item_by_id
        $product['has_discount'] = ($product['discount_price'] > 0 && $product['discount_price'] < $product['price']);
        
        $related_products = get_related_items($conn, $product['category_id'], $id, 4);
    }
}

if (!$product) {
    header('Location: products.php');
    exit;
}

// Set SEO Variables
$page_title = $product['name'];
if ($type === 'book' && !empty($product['author'])) {
    $page_title .= ' by ' . $product['author'];
}
$page_description = mb_substr(strip_tags($product['description'] ?? ''), 0, 160) . '...';
$og_image = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/" . $product['image'];
$og_type = "product.item";

require_once 'includes/header.php';

// JSON-LD Schema
$schema_data = [
    "@context" => "https://schema.org/",
    "@type" => "Product",
    "name" => $product['name'],
    "image" => $og_image,
    "description" => $page_description,
    "sku" => $product['id'], // Assuming ID is SKU
    "offers" => [
        "@type" => "Offer",
        "url" => (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]",
        "priceCurrency" => "NPR",
        "price" => $product['final_price'],
        "availability" => ($product['stock'] > 0) ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
        "itemCondition" => "https://schema.org/NewCondition"
    ]
];

if ($type === 'book') {
    $schema_data['@type'] = "Book";
    if (!empty($product['author'])) {
        $schema_data['author'] = [
            "@type" => "Person",
            "name" => $product['author']
        ];
    }
    if (!empty($product['isbn'])) {
        $schema_data['isbn'] = $product['isbn'];
    }
    if (!empty($product['publisher_name'])) {
        $schema_data['publisher'] = [
            "@type" => "Organization",
            "name" => $product['publisher_name']
        ];
    }
}
echo '<script type="application/ld+json">' . json_encode($schema_data) . '</script>';

?>

<div class="product-detail-page py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php" class="text-decoration-none">Shop</a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width: 200px;"><?php echo htmlspecialchars($product['name']); ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Product Image Section -->
            <div class="col-lg-5">
                <div class="product-gallery sticky-top" style="top: 100px;">
                    <div class="zoom-container overflow-hidden position-relative bg-white rounded-4 shadow-sm border mb-3" onmousemove="zoom(event)" style="cursor: crosshair;">
                        <img src="<?php echo $product['image']; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="img-fluid w-100" 
                             id="mainProductImage"
                             style="object-fit: contain; min-height: 400px; transition: transform 0.1s;">
                    </div>
                    <div class="text-center text-success small fw-bold"><i class="bi bi-whatsapp"></i> Click or Hover to Zoom</div>
                </div>

<script>
function zoom(e) {
    var zoomer = e.currentTarget;
    e.offsetX ? offsetX = e.offsetX : offsetX = e.touches[0].pageX;
    e.offsetY ? offsetY = e.offsetY : offsetX = e.touches[0].pageX;
    x = offsetX/zoomer.offsetWidth * 100;
    y = offsetY/zoomer.offsetHeight * 100;
    zoomer.querySelector('img').style.transformOrigin = x + '% ' + y + '%';
    zoomer.querySelector('img').style.transform = "scale(2)";
}

document.querySelector('.zoom-container').addEventListener('mouseleave', function() {
    this.querySelector('img').style.transform = "scale(1)";
});
</script>
            </div>

            <!-- Product Info Section -->
            <div class="col-lg-7">
                <div class="product-info-header mb-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary border border-primary px-3 rounded-pill"><?php echo htmlspecialchars($product['category_name'] ?? 'General'); ?></span>
                        <span class="badge bg-secondary-subtle text-secondary px-3 rounded-pill"><?php echo ucfirst($type); ?></span>
                    </div>
                    <h1 class="display-5 fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <?php if ($type === 'book' && !empty($product['author'])): ?>
                        <p class="text-muted fs-5 mb-3">By <span class="fw-bold text-dark"><?php echo htmlspecialchars($product['author']); ?></span></p>
                    <?php endif; ?>

                    <div class="price-box d-flex align-items-center gap-3 mb-4">
                        <h2 class="text-danger fw-bold mb-0">NPR <?php echo number_format($product['final_price'], 2); ?></h2>
                        <?php if ($product['has_discount']): ?>
                            <del class="text-muted fs-5">NPR <?php echo number_format($product['price'], 2); ?></del>
                            <span class="badge bg-danger rounded-pill"><?php echo round((($product['price'] - $product['final_price']) / $product['price']) * 100); ?>% OFF</span>
                        <?php endif; ?>
                    </div>

                    <div class="stock-status mb-4">
                        <?php if ($product['stock'] > 0): ?>
                            <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> In Stock (<?php echo $product['stock']; ?> available)</span>
                        <?php else: ?>
                            <span class="text-danger small fw-bold"><i class="bi bi-x-circle-fill me-1"></i> Out of Stock</span>
                        <?php endif; ?>
                    </div>

                    <p class="product-short-desc text-muted mb-5 fs-5">
                        <?php echo nl2br(htmlspecialchars(substr($product['description'] ?? 'No description available.', 0, 500))); ?>
                    </p>

                    <!-- Actions -->
                    <?php if ($product['stock'] > 0): ?>
                        <div class="d-flex flex-wrap gap-3 mb-5">
                            <div class="quantity-picker border rounded-pill d-flex align-items-center p-1" style="width: 140px;">
                                <button class="btn btn-link link-dark text-decoration-none px-3" onclick="updateQty(-1)">-</button>
                                <input type="number" id="purchase-qty" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control border-0 text-center fw-bold bg-transparent" readonly>
                                <button class="btn btn-link link-dark text-decoration-none px-3" onclick="updateQty(1)">+</button>
                            </div>
                            <button class=" responsive btn btn-success btn-lg rounded-pill px-5 flex-grow-1 fw-bold shadow-sm" onclick="buyOnWhatsApp()">
                                <i class="bi bi-whatsapp me-2"></i> अर्डर गर्नुहोस् (Order via WhatsApp)
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Features -->
                    <div class="row g-3 border-top pt-4">
                        <div class="col-6 col-md-4">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-truck fs-4 text-primary"></i>
                                <div class="small fw-bold">Fast Delivery <br><span class="text-muted fw-normal">In Birgunj</span></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-shield-check fs-4 text-primary"></i>
                                <div class="small fw-bold">Quality Assured <br><span class="text-muted fw-normal">100% Original</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Description -->
        <div class="mt-5 pt-5 border-top">
            <h3 class="fw-bold mb-4">Product Overview</h3>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="rich-text-content">
                    <?php echo nl2br(htmlspecialchars($product['description'] ?? 'No detailed description available.')); ?>
                </div>

                <?php if ($type === 'book'): ?>
                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-striped">
                            <thead class="bg-light">
                                <tr><th colspan="2">Specifications</th></tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($product['language'])): ?>
                                    <tr><td class="fw-bold" style="width: 30%;">Language</td><td><?php echo htmlspecialchars($product['language']); ?></td></tr>
                                <?php endif; ?>
                                <?php if (!empty($product['edition'])): ?>
                                    <tr><td class="fw-bold">Edition</td><td><?php echo htmlspecialchars($product['edition']); ?></td></tr>
                                <?php endif; ?>
                                <?php if (!empty($product['publisher_name'])): ?>
                                    <tr><td class="fw-bold">Publisher</td><td><?php echo htmlspecialchars($product['publisher_name']); ?></td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
            <div class="mt-5 pt-5 border-top">
                <h3 class="fw-bold mb-4">Related Products</h3>
                <div class="row g-4">
                    <?php foreach ($related_products as $rp): 
                        $rp_type = $type; // In related, assume same type for simple logic
                        $rp_id = $rp['id'];
                        $rp_name = $type === 'book' ? $rp['title'] : $rp['item_name'];
                        $rp_img = $type === 'book' ? 'assets/images/books/' . ($rp['cover_image'] ?: 'default.jpg') : 'assets/images/products/' . ($rp['image_url'] ?: 'default.jpg');
                        $rp_price = $product['final_price'];
                    ?>
                        <div class="col-6 col-md-3">
                            <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden product-card-hover position-relative">
                                <a href="product-detail.php?id=<?php echo $rp_id; ?>&type=<?php echo $rp_type; ?>" class="stretched-link">
                                    <img src="<?php echo $rp_img; ?>" class="card-img-top p-3" style="height: 180px; object-fit: contain;" alt="<?php echo htmlspecialchars($rp_name); ?>">
                                </a>
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-truncate mb-1"><?php echo htmlspecialchars($rp_name); ?></h6>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function updateQty(delta) {
    const input = document.getElementById('purchase-qty');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > <?php echo $product['stock']; ?>) val = <?php echo $product['stock']; ?>;
    input.value = val;
}

function buyOnWhatsApp() {
    const qty = document.getElementById('purchase-qty').value;
    const msg = `नमस्ते! म यो book/product किन्न चाहन्छु:\n\n` +
                `📦 सामान: <?php echo addslashes($product['name']); ?>\n` +
                `🆔 आईडी: <?php echo $id; ?>\n` +
                `🔢 मात्रा: ${qty}\n` +
                `💰 मूल्य: NPR <?php echo number_format($product['final_price'], 2); ?>\n` +
                `🖼️ फोटो: <?php echo (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]/" . $product['image']; ?>\n` +
                `🔗 लिङ्क: ${window.location.href}\n\n` +
                `कृपया अर्डर जानकारी दिनुहोला।`;
    
    window.open(`https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>?text=${encodeURIComponent(msg)}`, '_blank');
}
</script>

<style>
.quantity-picker input::-webkit-outer-spin-button,
.quantity-picker input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.product-card-hover {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.product-card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
}
</style>

<?php require_once 'includes/footer.php'; ?>