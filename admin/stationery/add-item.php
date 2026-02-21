<?php
// admin/add-item.php - Add New Product
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$categories = get_categories($conn);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }
    $item_name = sanitize($conn, $_POST['item_name']);
    $category_id = (int)$_POST['category_id'];
    $subcategory_id = isset($_POST['subcategory_id']) ? (int)$_POST['subcategory_id'] : null;
    $stock = (int)$_POST['stock'];
    $price = (float)$_POST['price'];
    $description = sanitize($conn, $_POST['description']);
    $image_url = 'default.jpg';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = '../../assets/images/products/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($file_ext, $allowed)) {
            $new_name = uniqid('prod_') . '.' . $file_ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_name)) {
                $image_url = $new_name;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid file type. Allowed: JPG, PNG, WEBP, GIF";
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("INSERT INTO items (item_name, category_id, subcategory_id, stock, price, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siiidss", $item_name, $category_id, $subcategory_id, $stock, $price, $description, $image_url);
        
        if ($stmt->execute()) {
            $item_id = $conn->insert_id;
            update_stock($conn, $item_id, $stock, 'in', 'Initial stock');
            header("Location: items.php?msg=added");
            exit;
        } else {
            $error = "Database error: " . $conn->error;
        }
    }
}

require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Add New Product</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Admin</a></li>
                        <li class="breadcrumb-item"><a href="items.php">Products</a></li>
                        <li class="breadcrumb-item active">Add Item</li>
                    </ol>
                </nav>
            </div>
            <a href="items.php" class="btn btn-light shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="row g-4">
                        <!-- Left Column: Primary Details -->
                        <div class="col-lg-8">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Product Name *</label>
                                <input type="text" name="item_name" class="form-control form-control-lg border-2" required 
                                       placeholder="e.g., Faber-Castell Color Pencils (24 Pack)">
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Main Category *</label>
                                    <select name="category_id" id="item_category" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>">
                                                <?php echo htmlspecialchars($cat['category_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Sub Category</label>
                                    <select name="subcategory_id" id="item_subcategory" class="form-select">
                                        <option value="">Select Sub Category</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Price (NPR) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">NPR</span>
                                        <input type="number" step="0.01" name="price" class="form-control border-start-0" required 
                                               min="0" placeholder="0.00">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Initial Stock *</label>
                                    <input type="number" name="stock" class="form-control" required 
                                           min="0" value="0">
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description" class="form-control" rows="6" 
                                          placeholder="Detailed product information..."></textarea>
                            </div>
                        </div>

                        <!-- Right Column: Media -->
                        <div class="col-lg-4">
                            <div class="card bg-light border-0">
                                <div class="card-body p-4 text-center">
                                    <label class="form-label fw-bold d-block text-start mb-3">Product Image</label>
                                    <div class="mb-3">
                                        <div id="imagePreviewContainer" class="bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-center overflow-hidden mx-auto" style="width: 200px; height: 200px; border: 2px dashed #dee2e6;">
                                            <i class="bi bi-image text-muted fs-1" id="placeholderIcon"></i>
                                            <img id="imagePreview" src="#" alt="Preview" class="img-fluid w-100 h-100 object-fit-cover d-none">
                                        </div>
                                    </div>
                                    <input type="file" name="image" id="imageInput" class="form-control form-control-sm" accept="image/*">
                                    <p class="text-muted x-small mt-2 mb-0">Recommended: 800x800px (Max 2MB)</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-5 opacity-10">

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                            <i class="bi bi-check-lg me-2"></i>Save Product
                        </button>
                        <a href="items.php" class="btn btn-light px-4 py-2 border shadow-sm">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Subcategory loading
    $('#item_category').on('change', function() {
        const categoryId = $(this).val();
        if (categoryId) {
            $.ajax({
                url: 'get_subcategories.php',
                type: 'GET',
                data: { category_id: categoryId },
                success: function(response) {
                    $('#item_subcategory').html(response);
                }
            });
        } else {
            $('#item_subcategory').html('<option value="">Select Sub Category</option>');
        }
    });

    // Image preview
    $('#imageInput').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).removeClass('d-none');
                $('#placeholderIcon').addClass('d-none');
                $('#imagePreviewContainer').css('border-style', 'solid');
            }
            reader.readAsDataURL(file);
        }
    });

    // Sidebar collapse state restoration if needed (header handles it but just in case)
});
</script>

<style>
    .x-small { font-size: 0.7rem; }
    .object-fit-cover { object-fit: cover; }
    .form-label { color: var(--text-muted); }
    .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.1); }
</style>

<?php require_once '../includes/footer.php'; ?>
