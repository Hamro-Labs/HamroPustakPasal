<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/Book.php';

$id = (int)($_GET['id'] ?? 0);
$type = $_GET['type'] ?? 'item';

$product = null;

if ($type === 'book') {
    $bookModel = new BookModel();
    $product = $bookModel->getBookById($id);
    if ($product) {
        $product['name'] = $product['title'];
        $product['image'] = 'assets/images/books/' . ($product['cover_image'] ?: 'default.jpg');
        $product['final_price'] = $product['discount_price'] > 0 ? $product['discount_price'] : $product['price'];
    }
} else {
    $product = get_item_by_id($conn, $id);
    if ($product) {
        $product['name'] = $product['item_name'];
        $product['image'] = 'assets/images/products/' . ($product['image_url'] ?: 'default.jpg');
    }
}

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

// Generate HTML for modal
$html = '
<div class="modal-header border-0 position-absolute end-0 top-0 z-3">
    <button type="button" class="btn-close bg-white bg-opacity-75 shadow-sm" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body p-0">
    <div class="row g-0">
        <div class="col-md-6 bg-light d-flex align-items-center justify-content-center p-4">
            <img src="'.$product['image'].'" class="img-fluid rounded shadow-sm" style="max-height: 300px;">
        </div>
        <div class="col-md-6 p-4">
            <h4 class="fw-bold mb-2 pe-4">'.htmlspecialchars($product['name']).'</h4>
            <div class="mb-3">
                <span class="fs-4 fw-bold text-danger">NPR '.number_format($product['final_price'], 2).'</span>
                '.($product['discount_price'] > 0 && $product['price'] > $product['discount_price'] ? '<del class="text-muted ms-2">NPR '.number_format($product['price'], 2).'</del>' : '').'
            </div>
            <p class="text-muted small mb-4">'.htmlspecialchars(substr($product['description'] ?? '', 0, 150)).'...</p>
            
            <div class="d-grid gap-2">
                <a href="product-detail.php?id='.$product['id'].'&type='.$type.'" class="btn btn-dark rounded-pill">View Full Details</a>
                <button class="btn btn-success rounded-pill" onclick="buyViaWhatsApp('.htmlspecialchars(json_encode($product)).')"><i class="bi bi-whatsapp"></i> Buy on WhatsApp</button>
            </div>
        </div>
    </div>
</div>';

echo json_encode(['success' => true, 'html' => $html]);
?>
