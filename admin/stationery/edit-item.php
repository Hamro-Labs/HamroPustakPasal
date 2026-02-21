<?php
// admin/edit-item.php - Edit Product
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

if (!isset($_GET['id'])) {
    header("Location: items.php");
    exit;
}

$id = (int)$_GET['id'];
$item = get_item_by_id($conn, $id);

if (!$item) {
    header("Location: items.php");
    exit;
}

$categories = get_categories($conn);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }
    $item_name = sanitize($conn, $_POST['item_name']);
    $category_id = (int)$_POST['category_id'];
    $new_stock = (int)$_POST['stock'];
    $price = (float)$_POST['price'];
    $description = sanitize($conn, $_POST['description']);
    $image_url = $item['image_url'];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = '../../assets/images/products/';
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($file_ext, $allowed)) {
            $new_name = uniqid('prod_') . '.' . $file_ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_name)) {
                $image_url = $new_name;
            }
        }
    }

    // Update stock logs if stock changed
    $old_stock = $item['stock'];
    if ($new_stock != $old_stock) {
        $diff = $new_stock - $old_stock;
        $type = $diff > 0 ? 'in' : 'out';
        update_stock($conn, $id, abs($diff), $type, 'Manual update from edit');
    }

    $stmt = $conn->prepare("UPDATE items SET item_name=?, category_id=?, stock=?, price=?, description=?, image_url=? WHERE id=?");
    $stmt->bind_param("siidssi", $item_name, $category_id, $new_stock, $price, $description, $image_url, $id);
    
    if ($stmt->execute()) {
        header("Location: items.php?msg=updated");
        exit;
    } else {
        $error = "Database error: " . $conn->error;
    }
}

require_once '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Edit Product</h2>
                    <a href="items.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Product Name *</label>
                                        <input type="text" name="item_name" class="form-control" required 
                                               value="<?php echo htmlspecialchars($item['item_name']); ?>">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Category *</label>
                                            <select name="category_id" class="form-select" required>
                                                <?php foreach ($categories as $cat): ?>
                                                    <option value="<?php echo $cat['id']; ?>" 
                                                            <?php echo ($item['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Price (NPR) *</label>
                                            <input type="number" step="0.01" name="price" class="form-control" required 
                                                   value="<?php echo $item['price']; ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Stock Quantity *</label>
                                        <input type="number" name="stock" class="form-control" required 
                                               value="<?php echo $item['stock']; ?>">
                                        <small class="text-muted">Current stock: <?php echo $item['stock']; ?> units</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($item['description']); ?></textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Current Image</label>
                                        <div class="mb-2">
                                            <img src="../../assets/images/products/<?php echo $item['image_url'] ?: 'default.jpg'; ?>" 
                                                 class="img-fluid rounded border" alt="Current" style="max-height: 200px;">
                                        </div>
                                        
                                        <label class="form-label">Change Image</label>
                                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                        
                                        <div class="mt-3 text-center">
                                            <img id="imagePreview" src="#" alt="New Preview" class="img-fluid rounded border" 
                                                 style="display:none; max-height: 200px;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg"></i> Update Product
                                </button>
                                <a href="items.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

