<?php
// index.php - Premium Homepage Redesign
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/Book.php';

// Get featured books (latest 10 books)
$featured_books = get_all_books(['limit' => 10]);

// Get new items (latest stationery arrivals)
$new_items = get_all_items($conn, 10);

// Get popular book categories
$book_categories = get_all_book_categories(['featured' => true]);

// Include header
$page_css = 'assets/css/index.css';
$page_title = "Home"; // Title will be "Home | Hamro Pustak Pasal"
$page_description = "Welcome to Hamro Pustak Pasal, the leading online bookstore and stationery shop in Birgunj. Discover a curated collection of academic books, novels, and office supplies.";

require_once 'includes/header.php';

// Organization Schema for Homepage
$org_schema = [
    "@context" => "https://schema.org",
    "@type" => "BookStore",
    "name" => "Hamro Pustak Pasal",
    "url" => (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]",
    "logo" => (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/assets/images/shop.png",
    "contactPoint" => [
        "@type" => "ContactPoint",
        "telephone" => "+977-9800000000", // Update with actual number if available, currently using placeholder or shop var if I knew it
        "contactType" => "customer service",
        "areaServed" => "NP",
        "availableLanguage" => ["en", "ne"]
    ],
    "sameAs" => [
        "https://www.facebook.com/hamropustakpasal",
        "https://www.instagram.com/hamropustakpasal"
    ]
];
echo '<script type="application/ld+json">' . json_encode($org_schema) . '</script>';
?>

<!-- Google Fonts: Outfit -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- AOS Animation Library -->
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />


<!-- Hero Section v2 -->
<section class="hero-v2">
    <img src="assets/images/shop.png" class="hero-bg" alt="Library Background" >
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content-v2" data-aos="fade-right">
            <div class="hero-badge">
                <i class="bi bi-sparkles"></i> Nepal's Premium Online Bookstore
            </div>
            <h1 class="hero-title">Choose  Your <span>Books</span> From Hamro Pustak Pasal </h1>
            <p class="hero-desc">Discover a curated collection of academic textbooks, competitive exam guides, and premium stationery essentials.</p>
            
            <form action="search.php" method="GET" class="search-box-v2">
                <input type="text" name="q" placeholder="Search by title, author, or ISBN..." required>
                <input type="hidden" name="type" value="all">
                <button type="submit">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>

            <div class="mt-5 d-flex gap-4 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill text-primary"></i> 100% Original
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill text-primary"></i> Fast Delivery
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill text-primary"></i> Best Prices
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Grid -->
<section class="cat-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-label">Explore Catalog</span>
            <h2 class="section-title-v2">Shopping Redefined</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <a href="products.php?type=books" class="category-card-v2">
                    <div class="cat-icon-v2 icon-academic">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4>Academic Books</h4>
                    <p class="text-muted small">School, College & University Textbooks</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <a href="products.php?type=books" class="category-card-v2">
                    <div class="cat-icon-v2 icon-competitive">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <h4>Competitive Exams</h4>
                    <p class="text-muted small">Loksewa, TSC, Banking & More</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <a href="products.php?type=items" class="category-card-v2">
                    <div class="cat-icon-v2 icon-stationery">
                        <i class="bi bi-pen"></i>
                    </div>
                    <h4>Stationery</h4>
                    <p class="text-muted small">Premium Office & Student Supplies</p>
                </a>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <a href="products.php?type=items" class="category-card-v2">
                    <div class="cat-icon-v2 icon-art">
                        <i class="bi bi-palette"></i>
                    </div>
                    <h4>Art & Craft</h4>
                    <p class="text-muted small">Professional Art materials</p>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Books Slider -->
<section class="product-grid-section bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="section-label">Most Wanted</span>
                <h2 class="section-title-v2 m-0">Featured Books</h2>
            </div>
            <a href="products.php?type=books" class="btn btn-primary rounded-pill px-4">View All</a>
        </div>

        <div class="row g-4">
            <?php foreach ($featured_books as $book): 
                $final_price = ($book['discount_price'] > 0) ? $book['discount_price'] : $book['price'];
                $full_image_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/assets/images/books/" . ($book['cover_image'] ?: 'default.jpg');
                $whatsapp_msg = "नमस्ते! म यो किताब किन्न चाहन्छु:\n\n📖 किताब: " . $book['title'] . "\n🆔 आईडी: " . $book['id'] . "\n💰 मूल्य: NPR " . number_format($final_price, 2) . "\n🖼️ फोटो: " . $full_image_url . "\n🔗 लिङ्क: " . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/product-detail.php?id=" . $book['id'] . "&type=book";
            ?>
                <div class="col-lg-10-item col-md-4 col-sm-6">
                    <div class="card-v2 shadow-sm">
                        <a href="product-detail.php?id=<?= $book['id'] ?>&type=book" class="stretched-link" aria-label="<?= htmlspecialchars($book['title']) ?>"></a>
                        <div class="img-box">
                            <a href="product-detail.php?id=<?= $book['id'] ?>&type=book">
                                <img src="assets/images/books/<?= $book['cover_image'] ?: 'default.jpg' ?>" alt="<?= htmlspecialchars($book['title']) ?>" onerror="this.src='assets/images/products/default.jpg'">
                            </a>

                            <div class="action-buttons">
                                <button class="btn-action view shadow mb-2 border-0 quick-view-btn" data-id="<?= $book['id'] ?>" data-type="book" title="Quick View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="send_whatsapp.php?number=<?php echo SHOP_WHATSAPP_NUMBER; ?>&message=<?php echo urlencode($whatsapp_msg); ?>&pid=<?php echo $book['id']; ?>&ptype=book&pname=<?php echo urlencode($book['title']); ?>&pprice=<?php echo $final_price; ?>&pimage=<?php echo urlencode('assets/images/books/' . ($book['cover_image'] ?: 'default.jpg')); ?>" target="_blank" class="btn-action whatsapp shadow" title="Order on WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                            </div>

                            <?php if ($book['discount_price'] > 0): ?>
                                <span class="badge bg-danger position-absolute top-0 start-0 m-3 rounded-pill">Sale</span>
                            <?php endif; ?>
                        </div>
                        <div class="content text-center">
                            <div class="text-muted small mb-1"><?= htmlspecialchars($book['category_name']) ?></div>
                            <h6 class="fw-bold mb-3"><a href="product-detail.php?id=<?= $book['id'] ?>&type=book" class="text-decoration-none text-dark"><?= htmlspecialchars($book['title']) ?></a></h6>
                            <div class="price">
                                NPR <?= number_format($final_price, 2) ?>
                                <?php if ($book['discount_price'] > 0): ?>
                                    <span class="old-price">NPR <?= number_format($book['price'], 2) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features Row -->


<!-- New Arrivals (Mixed) -->
<section class="product-grid-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="section-label">Fresh Stock</span>
                <h2 class="section-title-v2 m-0">Latest Stationery Arrivals</h2>
            </div>
            <a href="products.php?type=items" class="btn btn-outline-primary rounded-pill px-4">Browse All</a>
        </div>

        <div class="row g-4">
            <?php foreach ($new_items as $item): 
                $final_price = ($item['discount_price'] > 0) ? $item['discount_price'] : $item['price'];
                $full_image_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/assets/images/products/" . ($item['image_url'] ?: 'default.jpg');
                $whatsapp_msg = "नमस्ते! म यो सामान किन्न चाहन्छु:\n\n📦 सामान: " . $item['item_name'] . "\n🆔 आईडी: " . $item['id'] . "\n💰 मूल्य: NPR " . number_format($final_price, 2) . "\n🖼️ फोटो: " . $full_image_url . "\n🔗 लिङ्क: " . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]/product-detail.php?id=" . $item['id'] . "&type=item";
            ?>
                <div class="col-lg-10-item col-md-4 col-sm-6">
                    <div class="card-v2 shadow-sm">
                        <a href="product-detail.php?id=<?= $item['id'] ?>&type=item" class="stretched-link" aria-label="<?= htmlspecialchars($item['item_name']) ?>"></a>
                        <div class="img-box">
                            <a href="product-detail.php?id=<?= $item['id'] ?>&type=item">
                                <img src="assets/images/products/<?= $item['image_url'] ?: 'default.jpg' ?>" alt="<?= htmlspecialchars($item['item_name']) ?>" onerror="this.src='assets/images/products/default.jpg'">
                            </a>

                            <div class="action-buttons">
                                <button class="btn-action view shadow mb-2 border-0 quick-view-btn" data-id="<?= $item['id'] ?>" data-type="item" title="Quick View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="send_whatsapp.php?number=<?php echo SHOP_WHATSAPP_NUMBER; ?>&message=<?php echo urlencode($whatsapp_msg); ?>&pid=<?php echo $item['id']; ?>&ptype=item&pname=<?php echo urlencode($item['item_name']); ?>&pprice=<?php echo $final_price; ?>&pimage=<?php echo urlencode('assets/images/products/' . ($item['image_url'] ?: 'default.jpg')); ?>" target="_blank" class="btn-action whatsapp shadow" title="Order on WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                        <div class="content text-center">
                            <div class="text-muted small mb-1"><?= htmlspecialchars($item['category_name']) ?></div>
                            <h6 class="fw-bold mb-3"><a href="product-detail.php?id=<?= $item['id'] ?>&type=item" class="text-decoration-none text-dark"><?= htmlspecialchars($item['item_name']) ?></a></h6>
                            <div class="price">
                                NPR <?= number_format($final_price, 2) ?>
                                <?php if ($item['discount_price'] > 0): ?>
                                    <span class="old-price">NPR <?= number_format($item['price'], 2) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>