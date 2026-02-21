<?php
// admin/add_book_category.php - Add Book Category
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

// Get parent categories for dropdown
$parent_categories = $conn->query("SELECT id, name FROM book_categories WHERE parent_id IS NULL ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = sanitize($conn, trim($_POST['category_name']));
    $parent_id = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
    $description = sanitize($conn, trim($_POST['description'] ?? ''));

    if (!empty($category_name)) {
        $slug = generate_slug($category_name);

        // Check if slug already exists
        $check_stmt = $conn->prepare("SELECT id FROM book_categories WHERE slug = ?");
        $check_stmt->bind_param("s", $slug);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) {
            $slug = $slug . '-' . time();
        }

        $stmt = $conn->prepare("INSERT INTO book_categories (name, slug, parent_id, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $category_name, $slug, $parent_id, $description);
        if ($stmt->execute()) {
            $success = "Category added successfully!";
            // Redirect to categories list
            header("Location: book_categories.php");
            exit;
        } else {
            $error = "Failed to add category.";
        }
    } else {
        $error = "Category name is required.";
    }
}

require_once '../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Add Book Category</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="book_categories.php">Book Categories</a></li>
                <li class="breadcrumb-item active">Add</li>
            </ol>
        </nav>
    </div>
</div>


<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white py-3 border-0">
                <h5 class="mb-0 small fw-bold text-uppercase tracking-wider">
                    <i class="bi bi-plus-circle me-2"></i>New Book Category
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Category Name *</label>
                        <input type="text" name="category_name" class="form-control rounded-3" required placeholder="e.g., Academic Books">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Parent Category</label>
                        <select name="parent_id" class="form-select rounded-3">
                            <option value="">-- Main Category --</option>
                            <?php foreach ($parent_categories as $parent): ?>
                                <option value="<?php echo $parent['id']; ?>">
                                    <?php echo htmlspecialchars($parent['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Leave empty for main category</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Optional description"></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-plus-lg me-2"></i>Add Category
                        </button>
                        <a href="book_categories.php" class="btn btn-secondary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-arrow-left me-2"></i>Back to Categories
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .tracking-wider { letter-spacing: 0.1em; }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0/dist/sweetalert2.all.min.js"></script>
<script>
<?php if ($error): ?>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?php echo addslashes($error); ?>',
    confirmButtonText: 'OK'
});
<?php endif; ?>

<?php if ($success): ?>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '<?php echo addslashes($success); ?>',
    confirmButtonText: 'OK'
});
<?php endif; ?>
</script>

<?php require_once '../includes/footer.php'; ?>