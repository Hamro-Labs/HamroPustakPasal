<?php
// admin/edit_main_category.php - Edit Main Category
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../includes/header.php';
require_admin();

$error = '';
$success = '';

$id = (int)($_GET['id'] ?? 0);
$category = null;

if ($id) {
    // Fetch category
    $stmt = $conn->prepare("SELECT * FROM book_categories WHERE id = ? AND parent_id IS NULL");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $category = $stmt->get_result()->fetch_assoc();
}

if (!$id || !$category) {
    $error = "Invalid or missing main category ID.";
}

// Update category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name']);
    $description = trim($_POST['description'] ?? '');

    if (!empty($category_name)) {
        $slug = generate_slug($category_name);

        // Check if slug already exists (excluding current category)
        $check_stmt = $conn->prepare("SELECT id FROM book_categories WHERE slug = ? AND id != ?");
        $check_stmt->bind_param("si", $slug, $id);
        $check_stmt->execute();
        if ($check_stmt->get_result()->num_rows > 0) {
            $slug = $slug . '-' . time();
        }

        $stmt = $conn->prepare("UPDATE book_categories SET name = ?, slug = ?, description = ? WHERE id = ? AND parent_id IS NULL");
        $stmt->bind_param("sssi", $category_name, $slug, $description, $id);
        if ($stmt->execute()) {
            $success = "Main category updated successfully!";
            // Redirect to main categories list
            header("Location: main_categories.php");
            exit;
        } else {
            $error = "Failed to update main category.";
        }
    } else {
        $error = "Category name is required.";
    }
}

require_once '../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Edit Main Category</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="main_categories.php">Main Categories</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
</div>


<?php if ($category): ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white py-3 border-0">
                <h5 class="mb-0 small fw-bold text-uppercase tracking-wider">
                    <i class="bi bi-pencil me-2"></i>Edit Main Category
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Category Name *</label>
                        <input type="text" name="category_name" class="form-control rounded-3" required placeholder="e.g., Academic Books" value="<?php echo htmlspecialchars($category['name']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Optional description"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-pencil me-2"></i>Update Main Category
                        </button>
                        <a href="main_categories.php" class="btn btn-secondary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-arrow-left me-2"></i>Back to Main Categories
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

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