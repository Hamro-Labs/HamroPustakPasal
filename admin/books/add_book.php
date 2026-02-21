<?php
/**
 * admin/books/add_book.php - Add New Book
 * Professional version with full fields and AI generator support.
 */
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_once '../../includes/lang.php'; // For CSRF etc if defined there
require_admin();

// Helper for CSRF (if not already defined in auth/lang)
if (!function_exists('generate_csrf_token')) {
    function generate_csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

// Data Fetching for Dropdowns
$publishers = $conn->query("SELECT id, name FROM publishers WHERE is_active = 1 ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
$mainCats = $conn->query("SELECT id, name FROM book_categories WHERE parent_id IS NULL AND is_active = 1 ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);

$page_title = "Add New Book";
require_once '../includes/header.php';
?>

<!-- Specific Styles -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .image-drop-zone { border: 2px dashed #ddd; transition: all 0.2s; cursor: pointer; background: #f8f9fa; border-radius: 12px; }
    .image-drop-zone:hover { border-color: var(--bs-primary); background: #f1f5f9; }
    .keyword-chip { background: #e9ecef; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px; }
    .keyword-chip .remove-tag { cursor: pointer; color: #dc3545; font-weight: bold; }
    .card { border: none; border-radius: 12px; }
    .fw-600 { font-weight: 600; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1">Add New Book</h2>
            <p class="text-muted small mb-0">Create a new entry in your digital library.</p>
        </div>
        <a href="books.php" class="btn btn-outline-secondary shadow-sm"><i class="bi bi-arrow-left me-2"></i>Back to List</a>
    </div>

    <form id="bookForm" action="process_add_book.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        
        <div class="row g-4">
            <!-- Left Column: Inputs -->
            <div class="col-lg-8">
                <!-- 1. General Info -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-info-circle me-2"></i>General Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-600">Book Title <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <input type="text" class="form-control" name="title" id="title" required placeholder="Full book title">
                                <button class="btn btn-primary px-4" type="button" id="btnGenTitle">
                                    <i class="bi bi-magic me-1"></i> Suggest
                                </button>
                            </div>
                            <div id="titleSuggestionsContainer" class="mt-2"></div>
                        </div>
                        
                        <div class="row g-3">
                             <div class="col-md-6">
                                <label class="form-label fw-600">Author Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="author" id="author" required placeholder="Full name of author">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">Publisher <span class="text-danger">*</span></label>
                                <select class="form-select select2" name="publisher_id" id="publisher_id" required>
                                    <option value="">Select Publisher</option>
                                    <?php foreach ($publishers as $p): ?>
                                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                         <div class="row g-3 mt-1">
                             <div class="col-md-6">
                                <label class="form-label fw-600">Main Category <span class="text-danger">*</span></label>
                                <select class="form-select select2" name="main_category" id="main_category" required>
                                    <option value="">Select Main Category</option>
                                    <?php foreach ($mainCats as $c): ?>
                                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-600">Sub Category <span class="text-danger">*</span></label>
                                <select class="form-select select2" name="category_id" id="category_id" required disabled>
                                    <option value="">Select Main Category First</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Pricing & Meta -->
                <div class="card shadow-sm mb-4">
                     <div class="card-header bg-white py-3 border-bottom">
                         <h5 class="mb-0 fw-bold text-success"><i class="bi bi-tags me-2"></i>Pricing & Details</h5>
                     </div>
                     <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-600">Price (Rs.) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="price" id="price" required step="0.01" min="0">
                            </div>
                             <div class="col-md-4">
                                <label class="form-label fw-600">Discount Price</label>
                                <input type="number" class="form-control" name="discount_price" step="0.01" min="0">
                            </div>
                             <div class="col-md-4">
                                <label class="form-label fw-600">Stock Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="stock" id="stock" required min="0" value="100">
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-4">
                                <label class="form-label fw-600">Language</label>
                                <select class="form-select" name="language">
                                    <option value="Nepali">Nepali</option>
                                    <option value="English">English</option>
                                    <option value="Both">Both/Bilingual</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-600">Edition</label>
                                <input type="text" class="form-control" name="edition" placeholder="e.g. 2082 Rev." value="2082">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-600">Priority (Higher = Top)</label>
                                <input type="number" class="form-control" name="priority" value="0">
                            </div>
                        </div>
                     </div>
                </div>

                <!-- 3. Description & SEO -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-warning"><i class="bi bi-magic me-2"></i>Description & SEO</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-600 mb-0">Book Description <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-sm btn-outline-dark shadow-sm" id="btnGenDesc">
                                    <i class="bi bi-stars me-1 text-primary"></i> Gen AI Description
                                </button>
                            </div>
                            <textarea class="form-control" name="description" id="description" rows="8" required placeholder="Detailed book overview..."></textarea>
                        </div>

                        <div>
                            <label class="form-label fw-600">Search Keywords</label>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" id="keywordInput" placeholder="Add relevant tags (Press Enter)">
                                <button class="btn btn-outline-success" type="button" id="btnMagicKeywords">
                                    <i class="bi bi-lightning-charge"></i> Magic
                                </button>
                            </div>
                            <div id="keywordsContainer" class="d-flex flex-wrap gap-2 py-2"></div>
                            <input type="hidden" name="search_keywords" id="search_keywords_hidden">
                            <small class="text-muted">Keywords help users find this book more easily.</small>
                        </div>
                    </div>
                </div>

                <div class="d-grid mb-5">
                    <button type="submit" class="btn btn-primary btn-lg py-3 shadow-lg fw-bold"><i class="bi bi-save2 me-2"></i>SAVE NEW BOOK RECORD</button>
                </div>
            </div>

            <!-- Right Column: Card Preview -->
            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 80px;">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h6 class="mb-0 fw-bold text-muted small text-uppercase">Card Preview</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="image-drop-zone p-4 text-center d-flex flex-column align-items-center justify-content-center mb-3" style="min-height: 250px;" onclick="document.getElementById('cover_image').click()" id="imageDropArea">
                             <div id="sidebarPreviewImg" class="w-100">
                                <i class="bi bi-book display-4 text-muted opacity-25"></i>
                                <p class="small text-muted mb-0 mt-2">Click to Upload Cover Image</p>
                             </div>
                             <input type="file" name="cover_image" id="cover_image" class="d-none" accept="image/*">
                        </div>

                        <div class="p-2 border rounded-3 bg-light bg-opacity-50">
                            <div class="mb-2">
                                <span class="badge bg-primary-subtle text-primary" id="previewBadge">Uncategorized</span>
                            </div>
                            <h6 class="fw-bold mb-1" id="previewTitle">New Book Entry</h6>
                            <p class="small text-muted mb-3" id="previewAuthor">-</p>
                            <h5 class="text-success fw-bold mb-0" id="previewPrice">रु 0.00</h5>
                        </div>

                         <div class="alert alert-info mt-4 small border-0 bg-info bg-opacity-10 py-2">
                             <i class="bi bi-info-circle me-1"></i> Data is validated before saving to the database.
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Page Logic -->
<script src="../assets/js/add-book.js?v=<?= time() ?>"></script>

<?php require_once '../includes/footer.php'; ?>
