<?php
/**
 * admin/edit_book.php - Edit Existing Book
 * Based on add_book.php structure, modified for editing.
 */
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

/**
 * Fetch book data by ID
 */
function fetchBook($book_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("
            SELECT b.*, bc.parent_id as main_category_id, bc2.name as main_category_name, bc.name as subcategory_name
            FROM books b
            LEFT JOIN book_categories bc ON b.category_id = bc.id
            LEFT JOIN book_categories bc2 ON bc.parent_id = bc2.id
            WHERE b.id = ? AND b.deleted_at IS NULL
        ");
        $stmt->bind_param('i', $book_id);
        $stmt->execute();
        $book = $stmt->get_result()->fetch_assoc();
        return $book;
    } catch (Exception $e) {
        error_log("Error fetching book: " . $e->getMessage());
        return null;
    }
}

/**
 * Fetch dropdown data for form
 */
function fetchDropdownData() {
    global $conn;
    return [
        'publishers' => $conn->query("SELECT id, name FROM publishers WHERE is_active = 1 ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC),
        'mainCats' => $conn->query("SELECT id, name FROM book_categories WHERE parent_id IS NULL AND is_active = 1 ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC),
        'exams' => $conn->query("SELECT id, exam_name FROM exams WHERE is_active = 1 ORDER BY exam_name")->fetch_all(MYSQLI_ASSOC)
    ];
}

/**
 * Fetch subcategories for a main category
 */
function fetchSubcategories($main_category_id) {
    global $conn;
    if (!$main_category_id) return [];
    try {
        $stmt = $conn->prepare("SELECT id, name FROM book_categories WHERE parent_id = ? AND is_active = 1 ORDER BY sort_order, name");
        $stmt->bind_param('i', $main_category_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Handle AJAX request for subcategories
 */
function handleAjaxSubcategories() {
    global $conn;
    header('Content-Type: application/json; charset=utf-8');
    $parent_id = (int)$_GET['parent_id'];
    try {
        $stmt = $conn->prepare("SELECT id, name FROM book_categories WHERE parent_id = ? AND is_active = 1 ORDER BY sort_order, name");
        $stmt->bind_param('i', $parent_id);
        $stmt->execute();
        $cats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $options = '<option value="">Select Sub Category</option>';
        foreach ($cats as $c) {
            $options .= '<option value="'.$c['id'].'">'.htmlspecialchars($c['name']).'</option>';
        }
        echo json_encode(['success' => true, 'options' => $options]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Get book ID from URL
$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$book_id) {
    header('Location: books.php?error=invalid_id');
    exit;
}

// Handle AJAX
if (isset($_GET['parent_id']) && is_numeric($_GET['parent_id'])) {
    handleAjaxSubcategories();
}

// Fetch book data
$book = fetchBook($book_id);
if (!$book) {
    header('Location: books.php?error=book_not_found');
    exit;
}

// AJAX: Handle Subcategories
if (isset($_GET['parent_id']) && is_numeric($_GET['parent_id'])) {
    header('Content-Type: application/json; charset=utf-8');
    $parent_id = (int)$_GET['parent_id'];
    try {
        $stmt = $conn->prepare("SELECT id, name FROM book_categories WHERE parent_id = ? AND is_active = 1 ORDER BY sort_order, name");
        $stmt->bind_param('i', $parent_id);
        $stmt->execute();
        $cats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $options = '<option value="">Select Sub Category</option>';
        foreach ($cats as $c) {
            $options .= '<option value="'.$c['id'].'">'.htmlspecialchars($c['name']).'</option>';
        }
        echo json_encode(['success' => true, 'options' => $options]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Fetch dropdown data
$dropdownData = fetchDropdownData();
$publishers = $dropdownData['publishers'];
$mainCats = $dropdownData['mainCats'];
$exams = $dropdownData['exams'];

// Determine main category and fetch subcategories
$main_category_id = $book['main_category_id'];
if (!$main_category_id && $book['category_id']) {
    $stmt = $conn->prepare("SELECT parent_id FROM book_categories WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $book['category_id']);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if ($result && $result['parent_id']) {
        $main_category_id = $result['parent_id'];
    }
}
$subCats = fetchSubcategories($main_category_id);

// Determine main and subcategory for pre-selection
$main_category_id = null;
$sub_category_id = null;
if (!empty($book['category_id'])) {
    $stmt = $conn->prepare("SELECT id, parent_id FROM book_categories WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $book['category_id']);
    $stmt->execute();
    $cat = $stmt->get_result()->fetch_assoc();
    if ($cat) {
        if ($cat['parent_id'] === null) {
            $main_category_id = $cat['id'];
        } else {
            $main_category_id = $cat['parent_id'];
            $sub_category_id = $cat['id'];
        }
    }
}
if (!$main_category_id && !empty($book['main_category_id'])) {
    $main_category_id = $book['main_category_id'];
}
$subCats = fetchSubcategories($main_category_id);

require_once '../includes/header.php';
?>

<!-- Dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="../../assets/css/edit-book.css">

<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Book</h2>
            <p class="text-muted small mb-0">Modify book details and update information.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light border shadow-sm" onclick="location.reload()"><i class="bi bi-arrow-clockwise me-2"></i>Refresh</button>
            <a href="books.php" class="btn btn-outline-primary border shadow-sm"><i class="bi bi-list-ul me-2"></i>Library</a>
            <a href="view_book.php?id=<?= $book_id ?>" class="btn btn-outline-info border shadow-sm"><i class="bi bi-eye me-2"></i>View Book</a>
        </div>
    </div>

    <div id="message" class="mb-4">
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> Book updated successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> <?php echo htmlspecialchars($_GET['message'] ?? 'Unknown error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <form id="bookForm" action="process_edit_book.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        <input type="hidden" name="book_id" value="<?= $book_id ?>">
        <div class="row g-4">
            <!-- Left Column: Main Form -->
            <div class="col-xl-9 col-lg-8">
                <!-- 1. General Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-journal-text me-2"></i>General Information</h5>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3">Required Section</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-600">Book Title <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-lg" name="title" id="title" required
                                           placeholder="Enter full book title" value="<?= htmlspecialchars($book['title']) ?>">
                                    <button class="btn btn-primary px-4" type="button" onclick="window.bookManager.generateTitleSuggestions()">
                                        <i class="bi bi-stars me-2"></i>System Suggestions
                                    </button>
                                </div>
                                <div id="titleSuggestionsContainer"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-600">Author Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="author" id="author" required
                                       placeholder="e.g., Dr. Hari Prasad" value="<?= htmlspecialchars($book['author'] ?? '') ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-600">Publisher <span class="text-danger">*</span></label>
                                <select class="form-select select2" name="publisher_id" id="publisher_id" required>
                                    <option value="">Select Publisher</option>
                                    <?php foreach ($publishers as $p): ?>
                                        <option value="<?= $p['id'] ?>" <?= $book['publisher_id'] == $p['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($p['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-600">Main Category <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="main_category" name="main_category" required>
                                    <option value="">Select Main Category</option>
                                    <?php foreach ($mainCats as $c): ?>
                                        <option value="<?= $c['id'] ?>" <?= ($main_category_id == $c['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($c['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-600">Sub Category <span class="text-danger">*</span></label>
                                <select class="form-select select2" name="category_id" id="category_id" required <?= $main_category_id ? '' : 'disabled' ?>>
                                    <option value=""><?= $main_category_id ? 'Select Sub Category' : 'Select Main Category First' ?></option>
                                    <?php if ($main_category_id && $subCats): ?>
                                        <?php foreach ($subCats as $sub): ?>
                                            <option value="<?= $sub['id'] ?>" <?= ($book['category_id'] == $sub['id'] || $sub_category_id == $sub['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($sub['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Pricing & Identity -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-success"><i class="bi bi-tags me-2"></i>Pricing & Identity</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-600">Regular Price <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">रु</span>
                                    <input type="number" class="form-control" name="price" id="price" required step="0.01" min="0"
                                           value="<?= number_format($book['price'], 2, '.', '') ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-600">Sale Price (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text">रु</span>
                                    <input type="number" class="form-control" name="discount_price" id="discount_price" step="0.01" min="0"
                                           value="<?= $book['discount_price'] ? number_format($book['discount_price'], 2, '.', '') : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-600">Stock Count <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="stock" id="stock" required value="<?= $book['stock'] ?>" min="0">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-600">Priority (Higher = Top)</label>
                                <input type="number" class="form-control" name="priority" id="priority" value="<?= $book['priority'] ?? 0 ?>" min="0">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-600">Language</label>
                                <select class="form-select" name="language" id="language">
                                    <option value="Nepali" <?= $book['language'] == 'Nepali' ? 'selected' : '' ?>>Nepali</option>
                                    <option value="English" <?= $book['language'] == 'English' ? 'selected' : '' ?>>English</option>
                                    <option value="Both" <?= $book['language'] == 'Both' ? 'selected' : '' ?>>Both/Bilingual</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-600">Edition</label>
                                <input type="text" class="form-control" name="edition" id="edition"
                                       placeholder="e.g., 2081 Rev." value="<?= htmlspecialchars($book['edition'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Media & SEO -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-orange"><i class="bi bi-image me-2"></i>Media & Discoverability</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-lg-4">
                                <label class="form-label fw-600 d-block">Cover Image</label>
                                <div class="image-drop-zone border rounded-3 text-center mb-3 d-flex flex-column justify-content-center" id="imageDropArea" style="height: 280px;" onclick="document.getElementById('cover_image').click()">
                                    <div id="imagePreview" class="mb-2">
                                        <?php if ($book['cover_image'] && file_exists("../../assets/images/books/" . $book['cover_image'])): ?>
                                            <img src="../../assets/images/books/<?= htmlspecialchars($book['cover_image']) ?>" alt="Current cover" class="img-fluid rounded" style="max-height: 200px;">
                                        <?php else: ?>
                                            <i class="bi bi-cloud-arrow-up display-6 text-muted"></i>
                                            <p class="small text-muted mb-0">Drop image here or click to upload</p>
                                        <?php endif; ?>
                                    </div>
                                    <input type="file" name="cover_image" id="cover_image" class="d-none" accept="image/*">
                                    <input type="hidden" name="existing_cover_image" value="<?= htmlspecialchars($book['cover_image']) ?>">
                                </div>
                                <small class="text-muted">Leave empty to keep current image</small>
                            </div>
                            <div class="col-lg-8">
                                <div class="mb-3 position-relative">
                                    <label class="form-label fw-600">Book Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="description" id="description" rows="8" required
                                              placeholder="Detailed book description (English & Nepali)..."><?= htmlspecialchars($book['description'] ?? '') ?></textarea>
                                    <div class="d-flex justify-content-end gap-2 mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.bookManager.generateDescription('en')">
                                            <i class="bi bi-robot me-1"></i> Gen English
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-success" onclick="window.bookManager.generateDescription('np')">
                                            <i class="bi bi-translate me-1"></i> Gen Nepali
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-dark" onclick="window.bookManager.generateDescription('mixed')">
                                            <i class="bi bi-card-text me-1"></i> Gen Both
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-600">Search Keywords</label>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" id="keywordInput" placeholder="Press Enter to add tag">
                                        <button class="btn btn-outline-success" type="button" onclick="window.bookManager.generateKeywordsWithSystem()"><i class="bi bi-magic me-1"></i> System</button>
                                    </div>
                                    <div id="keywordsContainer" class="d-flex flex-wrap gap-2 mb-2">
                                        <?php
                                        $keywords = explode(',', $book['search_keywords'] ?? '');
                                        foreach ($keywords as $keyword):
                                            $keyword = trim($keyword);
                                            if (!empty($keyword)):
                                        ?>
                                            <span class="keyword-chip">
                                                <?= htmlspecialchars($keyword) ?>
                                                <span class="remove-keyword" onclick="removeKeyword(this)">×</span>
                                            </span>
                                        <?php
                                            endif;
                                        endforeach;
                                        ?>
                                    </div>
                                    <input type="hidden" name="search_keywords" id="search_keywords" value="<?= htmlspecialchars($book['search_keywords'] ?? '') ?>">
                                </div>
                                <div class="d-none">
                                    <label class="form-label fw-600">URL Slug (Auto)</label>
                                    <input type="text" class="form-control" name="slug" id="slug">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-3 d-md-flex justify-content-md-end mb-5">
                    <a href="books.php" class="btn btn-light px-5 py-2 border shadow-sm">Cancel</a>
                    <button type="submit" class="btn btn-success px-5 py-2 shadow-lg fw-bold"><i class="bi bi-check2-circle me-2"></i>UPDATE BOOK</button>
                </div>
            </div>

            <!-- Right Column: Sidebar Tools -->
            <div class="col-xl-3 col-lg-4">
                <!-- Quick Templates -->
                <div class="card border-0 shadow-sm mb-4 overflow-hidden">
                    <div class="card-header bg-gradient-success text-white py-3">
                        <h6 class="mb-0 fw-bold small"><i class="bi bi-pencil-square me-2 text-warning"></i>EDIT TOOLS</h6>
                    </div>
                    <div class="card-body p-2">
                        <button type="button" class="btn btn-link text-decoration-none w-100 text-start border-bottom p-3 text-dark hover-bg-light" onclick="restoreOriginal()">
                            <i class="bi bi-arrow-counterclockwise fs-5 me-2 text-primary"></i>
                            <span class="fw-bold">Restore Original</span>
                            <small class="d-block text-muted">Reset to saved values</small>
                        </button>
                        <button type="button" class="btn btn-link text-decoration-none w-100 text-start border-bottom p-3 text-dark hover-bg-light" onclick="duplicateBook()">
                            <i class="bi bi-files fs-5 me-2 text-info"></i>
                            <span class="fw-bold">Duplicate Book</span>
                            <small class="d-block text-muted">Create copy as new</small>
                        </button>
                        <button type="button" class="btn btn-link text-decoration-none w-100 text-start p-3 text-dark hover-bg-light" onclick="toggleStatus()">
                            <i class="bi bi-toggle-<?= $book['is_active'] ? 'on' : 'off' ?> fs-5 me-2 text-<?= $book['is_active'] ? 'success' : 'danger' ?>"></i>
                            <span class="fw-bold">Status: <?= $book['is_active'] ? 'Active' : 'Inactive' ?></span>
                            <small class="d-block text-muted">Toggle visibility</small>
                        </button>
                    </div>
                </div>

                <!-- Live Preview -->
                <div class="card border-0 shadow-sm sticky-top" style="top: 80px; z-index: 10;">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold small text-muted text-uppercase letter-spacing-1">Live Card Preview</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="preview-card border rounded-3 overflow-hidden shadow-sm bg-white">
                            <div class="preview-image-box bg-light text-center py-5 border-bottom" id="sidebarPreviewImg">
                                <?php if ($book['cover_image'] && file_exists("../../assets/images/books/" . $book['cover_image'])): ?>
                                    <img src="../../assets/images/books/<?= htmlspecialchars($book['cover_image']) ?>" alt="Book cover" class="img-fluid">
                                <?php else: ?>
                                    <i class="bi bi-image text-muted opacity-50 fs-1"></i>
                                <?php endif; ?>
                            </div>
                            <div class="p-3">
                                <span class="badge bg-secondary-subtle text-secondary small mb-2" id="previewBadge">
                                    <?= htmlspecialchars($book['subcategory_name'] ?? $book['main_category_name'] ?? 'Uncategorized') ?>
                                </span>
                                <h6 class="fw-bold mb-1 text-truncate" id="previewTitle"><?= htmlspecialchars($book['title']) ?></h6>
                                <p class="small text-muted mb-3" id="previewAuthor"><?= htmlspecialchars($book['author'] ?? '-') ?></p>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fw-bold text-primary fs-5" id="previewPrice">रु <?= number_format($book['price'], 2) ?></span>
                                    <i class="bi bi-pencil-square text-muted fs-5 opacity-25"></i>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 alert alert-warning py-2 px-3 small border-0 bg-warning bg-opacity-10 d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i>
                            <span>Changes are saved immediately.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
// Pass PHP book data to JS before loading external JS
window.bookManager = window.bookManager || {};
window.bookManager.originalData = <?php echo json_encode($book); ?>;
</script>
<script src="../../assets/js/edit-book.js"></script>

<?php require_once '../includes/footer.php'; ?>