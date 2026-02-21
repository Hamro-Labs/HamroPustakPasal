<?php
// admin/book_categories.php - Book Category Management
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

// Delete category (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM book_categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Category deleted successfully!";
    } else {
        $error = "Could not delete category.";
    }
}

// Get all categories with hierarchy
function get_categories_hierarchy($conn, $parent_id = null, $level = 0) {
    $categories = [];
    $indent = str_repeat("—", $level);

    $query = "SELECT bc.*, COUNT(b.id) as book_count
              FROM book_categories bc
              LEFT JOIN books b ON bc.id = b.category_id
              WHERE bc.parent_id " . ($parent_id === null ? "IS NULL" : "= $parent_id") . "
              GROUP BY bc.id
              ORDER BY bc.sort_order ASC, bc.name ASC";

    $result = $conn->query($query);

    while ($cat = $result->fetch_assoc()) {
        $cat['display_name'] = ($level > 0 ? $indent . " " : "") . $cat['name'];
        $cat['level'] = $level;
        $categories[] = $cat;

        // Get subcategories recursively
        $subcategories = get_categories_hierarchy($conn, $cat['id'], $level + 1);
        $categories = array_merge($categories, $subcategories);
    }

    return $categories;
}

$categories = get_categories_hierarchy($conn);

// Get parent categories for dropdown
$parent_categories = $conn->query("SELECT id, name FROM book_categories WHERE parent_id IS NULL ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Manage Book Categories</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Book Categories</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="add_book_category.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Add Category
        </a>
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

<!-- Categories List -->
<div class="row">
    <div class="col-12">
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
                                <th>Type</th>
                                <th>Books</th>
                                <th width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <div class="empty-state">
                                            <i class="bi bi-tags empty-state-icon"></i>
                                            <h4>No Categories</h4>
                                            <p>Add your first book category to organize your library!</p>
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
                                                    <strong><?php echo htmlspecialchars($cat['display_name']); ?></strong>
                                                    <?php if (!empty($cat['description'])): ?>
                                                        <small class="text-muted d-block"><?php echo htmlspecialchars($cat['description']); ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($cat['parent_id'] === null): ?>
                                                <span class="badge bg-primary">Main Category</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Subcategory</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $cat['book_count']; ?> books</span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="edit_book_category.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="book_categories.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this category? This will also delete all subcategories and may affect books.');">
                                                    <input type="hidden" name="delete_id" value="<?php echo $cat['id']; ?>">
                                                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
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


