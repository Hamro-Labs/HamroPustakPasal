<?php
// admin/edit_publisher.php - Edit Publisher

$error = '';
$success = '';
require_once '../../includes/auth.php';
require_once '../../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header("Location: publishers.php");
    exit;
}

// Fetch publisher
$stmt = $conn->prepare("SELECT * FROM publishers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$publisher = $stmt->get_result()->fetch_assoc();

if (!$publisher) {
    header("Location: publishers.php");
    exit;
}

// Update publisher
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $contact_email = sanitize($conn, $_POST['contact_email'] ?? '');
    $contact_phone = sanitize($conn, $_POST['contact_phone'] ?? '');
    $address = sanitize($conn, $_POST['address'] ?? '');
    $website = sanitize($conn, $_POST['website'] ?? '');
    
    if (!empty($name)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $stmt = $conn->prepare("UPDATE publishers SET name = ?, slug = ?, contact_email = ?, contact_phone = ?, address = ?, website = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $name, $slug, $contact_email, $contact_phone, $address, $website, $id);
        if ($stmt->execute()) {
            $success = "Publisher updated successfully!";
            // Redirect to publishers list
            header("Location: publishers.php");
            exit;
        } else {
            $error = "Failed to update publisher.";
        }
    } else {
        $error = "Publisher name is required.";
    }
}

require_once '../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Edit Publisher</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="publishers.php">Publishers</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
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

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white py-3 border-0">
                <h5 class="mb-0 small fw-bold text-uppercase tracking-wider">
                    <i class="bi bi-pencil me-2"></i>Edit Publisher
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Publisher Name *</label>
                        <input type="text" name="name" class="form-control rounded-3" required placeholder="e.g., Pearson Education" value="<?php echo htmlspecialchars($publisher['name']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Contact Email</label>
                        <input type="email" name="contact_email" class="form-control rounded-3" placeholder="contact@example.com" value="<?php echo htmlspecialchars($publisher['contact_email'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Contact Phone</label>
                        <input type="text" name="contact_phone" class="form-control rounded-3" placeholder="+977-XXXXXXXXXX" value="<?php echo htmlspecialchars($publisher['contact_phone'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Website</label>
                        <input type="url" name="website" class="form-control rounded-3" placeholder="https://www.example.com" value="<?php echo htmlspecialchars($publisher['website'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Address</label>
                        <textarea name="address" class="form-control rounded-3" rows="2" placeholder="Street, City, Country"><?php echo htmlspecialchars($publisher['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-pencil me-2"></i>Update Publisher
                        </button>
                        <a href="publishers.php" class="btn btn-secondary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-arrow-left me-2"></i>Back to Publishers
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

<?php require_once '../includes/footer.php'; ?>