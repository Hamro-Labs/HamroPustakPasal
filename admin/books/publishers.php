<?php
// admin/publishers.php - Publisher Management

$error = '';
$success = '';
require_once '../../includes/auth.php';
require_once '../../includes/db.php';


// Delete publisher
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("UPDATE publishers SET is_active = 0 WHERE id=$id");
    $success = "Publisher deactivated successfully!";
}

$publishers = $conn->query("SELECT p.*, COUNT(b.id) as book_count
                           FROM publishers p
                           LEFT JOIN books b ON p.id = b.publisher_id AND b.deleted_at IS NULL
                           GROUP BY p.id
                           ORDER BY p.name ASC")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Manage Publishers</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Publishers</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="add_publisher.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Add Publisher
        </a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
        <i class="bi bi-exclamation-circle me-2"></i><?php echo $error; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
        <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
    </div>
<?php endif; ?>

<!-- Publishers List -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 small fw-bold text-uppercase tracking-wider text-muted">
                    <i class="bi bi-list me-2"></i>Registered Publishers
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 small border-0">Company Info</th>
                                <th class="py-3 small border-0">Contact Details</th>
                                <th class="py-3 small border-0 text-center">Books</th>
                                <th class="pe-4 py-3 small border-0 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($publishers)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-building fs-1 opacity-25 d-block mb-3"></i>
                                        <p class="mb-0">No publishers found yet.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($publishers as $pub): ?>
                                    <tr class="<?php echo !$pub['is_active'] ? 'opacity-50 grayscale' : ''; ?>">
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($pub['name']); ?></div>
                                            <div class="x-small text-muted"><?php echo htmlspecialchars($pub['address'] ?: 'No address provided'); ?></div>
                                        </td>
                                        <td>
                                            <div class="small"><i class="bi bi-envelope me-1 text-muted"></i><?php echo htmlspecialchars($pub['contact_email'] ?: '-'); ?></div>
                                            <div class="small"><i class="bi bi-telephone me-1 text-muted"></i><?php echo htmlspecialchars($pub['contact_phone'] ?: '-'); ?></div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary-subtle text-primary rounded-pill border border-primary border-opacity-10 px-3">
                                                <?php echo $pub['book_count']; ?>
                                            </span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <div class="btn-group shadow-sm rounded-3 overflow-hidden">
                                                <a href="edit_publisher.php?id=<?php echo $pub['id']; ?>" class="btn btn-white btn-sm border" title="Edit"><i class="bi bi-pencil text-primary"></i></a>
                                                <a href="publishers.php?delete=<?php echo $pub['id']; ?>"
                                                   class="btn btn-white btn-sm border"
                                                   onclick="return confirm('Deactivate this publisher?');"
                                                   title="Deactivate">
                                                    <i class="bi bi-trash text-danger"></i>
                                                </a>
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

<style>
    .grayscale { filter: grayscale(1); }
    .x-small { font-size: 0.75rem; }
    .tracking-wider { letter-spacing: 0.1em; }
</style>

<?php require_once '../includes/footer.php'; ?>
