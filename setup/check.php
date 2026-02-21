<?php
// product-detail.php - Individual Product Page (Unified for Books & Items)
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/Book.php';

$id = (int)($_GET['id'] ?? 0);
$slug = sanitize($conn, $_GET['slug'] ?? '');
$type = $_GET['type'] ?? 'book'; // Default to book, but can be 'item'

$product = null;

if ($type === 'book') {
    if ($slug) {
        $product = get_book_by_slug($slug);
    } else {
        $product = get_book_by_id($id);
    }
} else {
    // Standard Item from items table
    if ($slug) {
        $stmt = $conn->prepare("SELECT i.*, c.category_name FROM items i LEFT JOIN categories c ON i.category_id = c.id WHERE i.slug = ? AND i.is_active = 1");
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
    } else {
        $product = get_item_by_id($conn, $id);
    }
}

if (!$product) {
    require_once 'includes/header.php';
    echo '<div class="container my-5 text-center py-5">
            <i class="bi bi-exclamation-triangle display-1 text-muted"></i>
            <h2 class="mt-4">Product Not Found</h2>
            <p class="text-muted">The item you are looking for might have been removed or is temporarily unavailable.</p>
            <a href="products.php" class="btn btn-primary mt-3">Browse all products</a>
          </div>';
    require_once 'includes/footer.php';
    exit;
}

// Map common fields to avoid "undefined index"
$title = $product['title'] ?? $product['item_name'] ?? 'Product';
$author = $product['author'] ?? '';
$price = (float)$product['price'];
$discount_price = isset($product['discount_price']) ? (float)$product['discount_price'] : 0;
$stock = (int)($product['stock'] ?? 0);
$category_name = $product['category_name'] ?? ($product['name'] ?? 'General');
$description = $product['description'] ?? $product['short_description'] ?? '';
$image = '';

if ($type === 'book') {
    $image = 'assets/images/books/' . ($product['cover_image'] ?: 'default.jpg');
} else {
    $image = 'assets/images/products/' . ($product['image_url'] ?: 'default.jpg');
}

// Get related products
$related_products = [];
if ($type === 'book' && !empty($product['category_id'])) {
    $bookModel = new BookModel();
    $related_products = $bookModel->getRelatedBooks($product['category_id'], $product['id'], 4);
} else if (!empty($product['category_id'])) {
    $related_products = get_related_items($conn, $product['category_id'], $product['id'], 4);
}

require_once 'includes/header.php';
?>