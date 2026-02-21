<?php
// admin/view_book.php - Book Details View
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_once '../../includes/lang.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: books.php');
    exit;
}

// Fetch Data
$sql = "SELECT b.*, c.name as category_name, p.name as publisher_name, e.exam_name 
        FROM books b 
        LEFT JOIN book_categories c ON b.category_id = c.id 
        LEFT JOIN publishers p ON b.publisher_id = p.id
        LEFT JOIN exams e ON b.exam_id = e.id
        WHERE b.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    die("Book not found.");
}

require_once '../includes/header.php';
$img_path = !empty($book['cover_image']) ? '../../assets/images/books/' . $book['cover_image'] : '../../assets/images/no-image.png';
?>

<div class="container-fluid py-4 animate-fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Book Details</h1>
            <p class="text-muted mb-0">View complete information about this item.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="books.php" class="btn btn-light rounded-pill px-4 shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Back
            </a>
            <a href="edit_book.php?id=<?= $book['id'] ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-body p-0">
                    <div class="bg-light d-flex align-items-center justify-content-center p-5" style="min-height: 400px;">
                        <img src="<?= htmlspecialchars($img_path) ?>" class="img-fluid shadow-lg rounded-2" style="max-height: 350px; transform: perspective(800px) rotateY(-10deg);">
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 p-3 text-center">
                    <span class="badge bg-<?= $book['is_active'] ? 'success' : 'danger' ?>-subtle text-<?= $book['is_active'] ? 'success' : 'danger' ?> rounded-pill px-3 py-2">
                        <?= $book['is_active'] ? 'Active Listing' : 'Inactive' ?>
                    </span>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                     <h6 class="fw-bold text-muted text-uppercase small mb-3">Quick Actions</h6>
                     <div class="d-grid gap-2">
                         <a href="delete_book.php?id=<?= $book['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Delete this book permanently?');">Delete Book</a>
                     </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div>
                            <span class="badge bg-primary-subtle text-primary mb-2"><?= htmlspecialchars($book['category_name'] ?? 'Uncategorized') ?></span>
                            <h2 class="fw-bold mb-2"><?= htmlspecialchars($book['title']) ?></h2>
                            <p class="lead text-muted mb-0">by <span class="fw-semibold text-dark"><?= htmlspecialchars($book['author']) ?></span></p>
                        </div>
                        <div class="text-end">
                            <h3 class="fw-bold text-primary mb-0">Rs. <?= number_format($book['price'], 2) ?></h3>
                            <?php if($book['discount_price'] > 0): ?>
                                <small class="text-muted text-decoration-line-through">Rs. <?= number_format($book['discount_price'], 2) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="opacity-10 my-4">

                    <div class="row g-4 mb-4">
                        <div class="col-sm-6 col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-3 rounded-circle text-primary me-3"><i class="bi bi-shop"></i></div>
                                <div>
                                    <small class="text-muted d-block uppercase-xs">Publisher</small>
                                    <span class="fw-bold"><?= htmlspecialchars($book['publisher_name'] ?? 'N/A') ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-3 rounded-circle text-primary me-3"><i class="bi bi-layers"></i></div>
                                <div>
                                    <small class="text-muted d-block uppercase-xs">Stock</small>
                                    <span class="fw-bold"><?= $book['stock'] ?> Units</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-3 rounded-circle text-primary me-3"><i class="bi bi-translate"></i></div>
                                <div>
                                    <small class="text-muted d-block uppercase-xs">Language</small>
                                    <span class="fw-bold"><?= htmlspecialchars($book['language']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="fw-bold fs-6 text-uppercase text-muted mb-3">Description</h5>
                    <div class="bg-light p-4 rounded-3 text-secondary">
                        <?= nl2br(htmlspecialchars($book['description'])) ?>
                    </div>

                    <?php if($book['search_keywords']): ?>
                        <div class="mt-4">
                            <h6 class="fw-bold fs-6 text-uppercase text-muted mb-2">Keywords</h6>
                            <div>
                                <?php foreach(explode(',', $book['search_keywords']) as $tag): ?>
                                    <span class="badge bg-white border text-secondary me-1 mb-1"><?= trim($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="row g-3">
                 <div class="col-md-6">
                     <div class="card border-0 shadow-sm rounded-4 h-100">
                         <div class="card-body">
                             <small class="text-muted text-uppercase fw-bold">Inventory Status</small>
                             <div class="mt-2 d-flex align-items-center">
                                 <h4 class="mb-0 fw-bold me-2"><?= $book['stock'] ?></h4>
                                 <span class="badge bg-<?= $book['stock'] > 0 ? 'success' : 'danger' ?>"><?= $book['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?></span>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="col-md-6">
                     <div class="card border-0 shadow-sm rounded-4 h-100">
                         <div class="card-body">
                             <small class="text-muted text-uppercase fw-bold">Edition</small>
                             <h5 class="mt-2 fw-bold"><?= htmlspecialchars($book['edition'] ?: 'Standard') ?></h5>
                         </div>
                     </div>
                 </div>
            </div>
        </div>
    </div>
</div>

<style>
    .uppercase-xs { font-size: 0.75rem; letter-spacing: 0.5px; text-transform: uppercase; }
    .animate-fade-in { animation: fadeIn 0.5s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<?php require_once '../includes/footer.php'; ?>
