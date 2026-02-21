<?php
// admin/edit_book_category.php - Edit Book Category
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

$id = (int)($_GET['id'] ?? 0);
$category = null;

if ($id) {
    // Fetch category
    $stmt = $conn->prepare("SELECT * FROM book_categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $category = $stmt->get_result()->fetch_assoc();
}

if (!$id || !$category) {
    // Redirect or show error, but better to redirect if invalid ID
    header("Location: book_categories.php");
    exit;
}

// Get parent categories for dropdown (excluding self and descendants)
$parent_categories = $conn->query("SELECT id, name FROM book_categories WHERE parent_id IS NULL AND id != $id ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

// Update category
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        $error = "Security validation failed. Please try again.";
    } else {
        $category_name = sanitize($conn, trim($_POST['category_name']));
        $parent_id = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $description = sanitize($conn, trim($_POST['description'] ?? ''));
        $sort_order = (int)($_POST['sort_order'] ?? 0);
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        if (!empty($category_name)) {
            // Prevent circular reference
            if ($parent_id == $id) {
                $error = "A category cannot be its own parent.";
            } elseif ($parent_id) {
                // Check if the parent is a descendant of this category
                $check_circular = function($check_id, $check_parent) use (&$check_circular, $conn) {
                    if (!$check_parent) return false;
                    if ($check_parent == $check_id) return true;

                    $stmt = $conn->prepare("SELECT parent_id FROM book_categories WHERE id = ?");
                    $stmt->bind_param('i', $check_parent);
                    $stmt->execute();
                    $result = $stmt->get_result()->fetch_assoc();
                    if ($result && $result['parent_id']) {
                        return $check_circular($check_id, $result['parent_id']);
                    }
                    return false;
                };

                if ($check_circular($id, $parent_id)) {
                    $error = "Cannot set parent category as it would create a circular reference.";
                }
            }

            if (!$error) {
                // Generate Slug
                $slug = generate_slug($category_name);

                // Check if slug already exists (excluding current category)
                $check_stmt = $conn->prepare("SELECT id FROM book_categories WHERE slug = ? AND id != ?");
                $check_stmt->bind_param("si", $slug, $id);
                $check_stmt->execute();
                if ($check_stmt->get_result()->num_rows > 0) {
                    $slug = $slug . '-' . time();
                }

                $stmt = $conn->prepare("UPDATE book_categories SET name = ?, slug = ?, parent_id = ?, description = ?, sort_order = ?, is_featured = ?, is_active = ? WHERE id = ?");
                // Note: bind_param doesn't like passing literal null directly to 'i' type sometimes in strict mode, but variables work.
                $stmt->bind_param("ssisiiii", $category_name, $slug, $parent_id, $description, $sort_order, $is_featured, $is_active, $id);
                
                if ($stmt->execute()) {
                    $success = "Category updated successfully!";
                    // Refresh category data to show updated values
                     $stmt = $conn->prepare("SELECT * FROM book_categories WHERE id = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $category = $stmt->get_result()->fetch_assoc();
                    
                    // Optional: Redirect
                    // header("Location: book_categories.php");
                    // exit;
                } else {
                    $error = "Failed to update category: " . $conn->error;
                }
            }
        } else {
            $error = "Category name is required.";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Edit Book Category</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="book_categories.php">Book Categories</a></li>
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
                    <i class="bi bi-pencil me-2"></i>Edit Book Category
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
                        <label class="form-label small fw-bold text-muted">Parent Category</label>
                        <select name="parent_id" class="form-select rounded-3">
                            <option value="">-- Main Category --</option>
                            <?php foreach ($parent_categories as $parent): ?>
                                <option value="<?php echo $parent['id']; ?>" <?php echo $category['parent_id'] == $parent['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($parent['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Leave empty for main category</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Optional description"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control rounded-3" value="<?php echo $category['sort_order'] ?? 0; ?>" min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?php echo ($category['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_featured">
                                    Featured Category
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?php echo ($category['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-pencil me-2"></i>Update Category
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
}).then((result) => {
    if (result.isConfirmed) {
        window.location.href = 'book_categories.php';
    }
});
<?php endif; ?>
</script>

<?php require_once '../includes/footer.php'; ?>