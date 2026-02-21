<?php
// admin/exams.php - Exams Management (Lok Sewa, Engineering, Medical, etc.)
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

// Add exam
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_exam'])) {
    $exam_name = sanitize($conn, $_POST['exam_name'] ?? '');
    $slug = generate_slug($exam_name);
    $exam_type = sanitize($conn, $_POST['exam_type'] ?? 'Other');
    $conducting_body = sanitize($conn, $_POST['conducting_body'] ?? '');
    $description = sanitize($conn, $_POST['description'] ?? '');
    
    if (!empty($exam_name)) {
        $stmt = $conn->prepare("INSERT INTO exams (exam_name, slug, exam_type, conducting_body, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $exam_name, $slug, $exam_type, $conducting_body, $description);
        if ($stmt->execute()) {
            $success = "Exam added successfully!";
        } else {
            $error = "Failed to add exam.";
        }
    } else {
        $error = "Exam name cannot be empty.";
    }
}

// Delete exam
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM exams WHERE id=$id");
    $success = "Exam deleted successfully!";
}

// Get exams with book count
$exams = $conn->query("SELECT e.*, COUNT(b.id) as book_count 
                      FROM exams e 
                      LEFT JOIN books b ON e.id = b.exam_id 
                      GROUP BY e.id 
                      ORDER BY e.exam_name ASC")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2 class="page-title">
            <i class="bi bi-clipboard-check me-2"></i>Exam Preparation
        </h2>
        <div class="page-breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span>Books</span>
            <span>/</span>
            <span>Exams</span>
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
    <!-- Add Exam Form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-warning text-dark py-3">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>Add New Exam
                </h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Exam Name <span class="text-danger">*</span></label>
                        <input type="text" name="exam_name" class="form-control" required
                               placeholder="e.g., Lok Sewa Aayog">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Exam Type</label>
                        <select name="exam_type" class="form-select">
                            <option value="Other">Other</option>
                            <option value="Lok Sewa">Lok Sewa</option>
                            <option value="Engineering">Engineering</option>
                            <option value="Medical">Medical</option>
                            <option value="Management">Management</option>
                            <option value="Entrance">Entrance</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Conducting Body</label>
                        <input type="text" name="conducting_body" class="form-control"
                               placeholder="e.g., Public Service Commission">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"
                                  placeholder="Optional description"></textarea>
                    </div>
                    <button type="submit" name="add_exam" class="btn btn-warning w-100">
                        <i class="bi bi-check-lg me-2"></i>Add Exam
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Exams List -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-list me-2"></i>All Exams
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Exam Name</th>
                                <th>Type</th>
                                <th>Conducting Body</th>
                                <th>Books</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($exams)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No exams found. Add your first exam!
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($exams as $exam): ?>
                                    <tr>
                                        <td><?php echo $exam['id']; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($exam['exam_name']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo match($exam['exam_type']) {
                                                    'Lok Sewa' => 'primary',
                                                    'Engineering' => 'success',
                                                    'Medical' => 'danger',
                                                    'Management' => 'info',
                                                    default => 'secondary'
                                                };
                                            ?>"><?php echo $exam['exam_type']; ?></span>
                                        </td>
                                        <td><?php echo htmlspecialchars($exam['conducting_body'] ?? '-'); ?></td>
                                        <td>
                                            <span class="badge bg-warning text-dark"><?php echo $exam['book_count']; ?> books</span>
                                        </td>
                                        <td>
                                            <a href="exams.php?delete=<?php echo $exam['id']; ?>"
                                               class="action-btn delete"
                                               onclick="return confirm('Delete this exam?');"
                                               title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </a>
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

