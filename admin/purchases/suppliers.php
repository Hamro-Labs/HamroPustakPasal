<?php
// admin/suppliers.php - Supplier Management
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

// Add supplier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_supplier'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $supplier_name = trim($_POST['supplier_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $pan_number = trim($_POST['pan_number'] ?? '');
    
    if (!empty($supplier_name)) {
        $stmt = $conn->prepare("INSERT INTO suppliers (supplier_name, phone, address, pan_number) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $supplier_name, $phone, $address, $pan_number);
        if ($stmt->execute()) {
            $success = "Supplier added successfully!";
        } else {
            $error = "Failed to add supplier.";
        }
    } else {
        $error = "Supplier name is required.";
    }
}

// Delete supplier (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM suppliers WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Supplier deleted successfully!";
    } else {
        $error = "Could not delete supplier.";
    }
}

$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name ASC")->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<h2 class="mb-4 fw-bold">Manage Suppliers</h2>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Supplier</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Supplier Name *</label>
                                        <input type="text" name="supplier_name" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="text" name="phone" class="form-control" placeholder="01-XXXXXXX">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea name="address" class="form-control" rows="2"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">PAN Number</label>
                                        <input type="text" name="pan_number" class="form-control" placeholder="Enter PAN Number">
                                    </div>
                                    <button type="submit" name="add_supplier" class="btn btn-primary w-100">
                                        <i class="bi bi-check-lg"></i> Add Supplier
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">All Suppliers</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Supplier Name</th>
                                                <th>Phone</th>
                                                <th>Address</th>
                                                <th>PAN Number</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($suppliers)): ?>
                                                <tr><td colspan="6" class="text-center text-muted">No suppliers found.</td></tr>
                                            <?php else: ?>
                                                <?php foreach ($suppliers as $supplier): ?>
                                                    <tr>
                                                        <td><?php echo $supplier['id']; ?></td>
                                                        <td><strong><?php echo htmlspecialchars($supplier['supplier_name']); ?></strong></td>
                                                        <td><?php echo htmlspecialchars($supplier['phone']); ?></td>
                                                        <td><?php echo htmlspecialchars($supplier['address']); ?></td>
                                                        <td><?php echo htmlspecialchars($supplier['pan_number']); ?></td>
                                                        <td>
                                                            <form action="suppliers.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this supplier?');">
                                                                <input type="hidden" name="delete_id" value="<?php echo $supplier['id']; ?>">
                                                                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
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
            </div>
        </div>
    </div>
</div>

