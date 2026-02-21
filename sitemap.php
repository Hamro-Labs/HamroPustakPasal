<?php
// sitemap.php - Dynamic XML Sitemap Generator for Hamro Pustak Pasal
header("Content-Type: application/xml; charset=utf-8");

require_once 'includes/db.php';
require_once 'includes/Book.php';

// Base URL definition
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$base_url = $protocol . "://" . $_SERVER['HTTP_HOST'];

// Determine path relative to root if script is not in root (it is in root mainly)
// But just in case
$script_dir = dirname($_SERVER['PHP_SELF']);
if ($script_dir == '/' || $script_dir == '\\') {
    $script_dir = '';
}
// If sitemap.php is in root, base_url is sufficient.

echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

// 1. Static Pages
$static_pages = [
    '/' => '1.0',
    '/index.php' => '1.0',
    '/about.php' => '0.8',
    '/contact.php' => '0.8',
    '/products.php' => '0.9',
    '/products.php?type=books' => '0.9',
    '/products.php?type=items' => '0.9',
    '/products.php?category=academic' => '0.8',
    '/products.php?category=fiction' => '0.8',
    '/new-arrivals.php' => '0.8',
    '/offers.php' => '0.8',
    '/bestsellers.php' => '0.8'
];

foreach ($static_pages as $page => $priority) {
    echo '<url>';
    echo '<loc>' . htmlspecialchars($base_url . $page) . '</loc>';
    echo '<changefreq>daily</changefreq>';
    echo '<priority>' . $priority . '</priority>';
    echo '</url>';
}

// 2. Dynamic Pages: Books
$bookModel = new BookModel();
$books = $bookModel->getAllBooks(['limit' => 2000]); // Fetch up to 2000 books

foreach ($books as $book) {
    $last_mod = date('Y-m-d', strtotime($book['updated_at'] ?? $book['created_at']));
    echo '<url>';
    echo '<loc>' . htmlspecialchars($base_url . '/product-detail.php?id=' . $book['id'] . '&type=book') . '</loc>';
    echo '<lastmod>' . $last_mod . '</lastmod>';
    echo '<changefreq>weekly</changefreq>';
    echo '<priority>0.7</priority>';
    echo '</url>';
}

// 3. Dynamic Pages: Items (Stationery)
// get_all_items($conn, $limit, $category_id, $search, $order_by)
$items = get_all_items($conn, 2000);

foreach ($items as $item) {
    $last_mod = date('Y-m-d', strtotime($item['updated_at'] ?? $item['created_at']));
    echo '<url>';
    echo '<loc>' . htmlspecialchars($base_url . '/product-detail.php?id=' . $item['id'] . '&type=item') . '</loc>';
    echo '<lastmod>' . $last_mod . '</lastmod>';
    echo '<changefreq>weekly</changefreq>';
    echo '<priority>0.7</priority>';
    echo '</url>';
}

echo '</urlset>';
?>
