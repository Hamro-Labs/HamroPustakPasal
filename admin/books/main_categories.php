<?php
// admin/main_categories.php - Main Book Categories Management
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

// Delete main category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }
    $id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM book_categories WHERE id=? AND parent_id IS NULL");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Main category deleted.";
    } else {
        $error = "Failed to delete main category.";
    }
}

// Fetch all main categories
$main_categories = $conn->query("SELECT * FROM book_categories WHERE parent_id IS NULL ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
require_once '../includes/header.php';
?>
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Manage Main Categories</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Main Categories</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="add_main_category.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Add Main Category
        </a>
    </div>
</div>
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
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-list me-2"></i>All Main Categories</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($main_categories)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <div class="empty-state">
                                            <i class="bi bi-tags empty-state-icon"></i>
                                            <h4>No Main Categories</h4>
                                            <p>Add your first main book category!</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($main_categories as $cat): ?>
                                    <tr>
                                        <td><?php echo $cat['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($cat['description'] ?? ''); ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="edit_main_category.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="main_categories.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this main category?');">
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
