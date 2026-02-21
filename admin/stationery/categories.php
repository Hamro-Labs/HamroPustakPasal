<?php
// admin/categories.php - Category Management
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $category_name = trim($_POST['category_name'] ?? '');
    if (!empty($category_name)) {
        $slug = generate_slug($category_name);
        $description = trim($_POST['description'] ?? '');
        $stmt = $conn->prepare("INSERT INTO categories (category_name, slug, description) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $category_name, $slug, $description);
        if ($stmt->execute()) {
            $success = "Category added successfully!";
        } else {
            $error = "Failed to add category.";
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}

// Delete category (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Category deleted successfully!";
    } else {
        $error = "Could not delete category.";
    }
}

// Get categories with item count
$categories = $conn->query("SELECT c.*, COUNT(i.id) as item_count 
                           FROM categories c 
                           LEFT JOIN items i ON c.id = i.category_id 
                           GROUP BY c.id 
                           ORDER BY c.category_name ASC")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2 class="page-title">
            <i class="bi bi-tags me-2"></i>Product Categories
        </h2>
        <div class="page-breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span>Products</span>
            <span>/</span>
            <span>Categories</span>
        </div>
    </div>
</div>

<!-- Alert Messages -->
<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i><?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- Add Category Form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>Add New Category
                </h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="mb-3">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="category_name" class="form-control" required
                               placeholder="e.g., Pens & Pencils">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Optional description"></textarea>
                    </div>
                    <button type="submit" name="add_category" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-2"></i>Add Category
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Categories List -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-list me-2"></i>All Categories
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Category Name</th>
                                <th>Products</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <div class="empty-state">
                                            <i class="bi bi-tags empty-state-icon"></i>
                                            <h4>No Categories</h4>
                                            <p>Add your first category to organize products!</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td><?php echo $cat['id']; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="category-icon me-3">
                                                    <i class="bi bi-tag-fill text-primary fs-5"></i>
                                                </div>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($cat['category_name']); ?></strong>
                                                    <?php if (!empty($cat['description'])): ?>
                                                        <small class="text-muted d-block"><?php echo htmlspecialchars($cat['description']); ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $cat['item_count']; ?> items</span>
                                        </td>
                                        <td>
                                            <form action="categories.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                                <input type="hidden" name="delete_id" value="<?php echo $cat['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                <button type="submit" class="action-btn delete border-0 bg-transparent" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .category-icon {
        width: 40px;
        height: 40px;
        background-color: rgba(102, 126, 234, 0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

