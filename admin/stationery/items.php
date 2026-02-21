<?php
// admin/items.php - Product Management (Stationery, Pens, Pencils, etc.)
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$items = get_all_items($conn);
$success = $_GET['msg'] ?? '';

require_once '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1">Products Management</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active">Products</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="categories.php" class="btn btn-light shadow-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-tags"></i> Categories
        </a>
        <a href="add-item.php" class="btn btn-primary shadow-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> Add Product
        </a>
    </div>
</div>

<!-- Alert Messages -->
<?php if ($success): ?>
    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span>Product action completed successfully!</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Products Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 py-3 bg-white">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-list me-2"></i>All Inventory
                <span class="badge bg-primary-subtle text-primary rounded-pill ms-2 x-small"><?php echo count($items); ?> Total</span>
            </h5>
            <div class="flex-grow-1 max-w-md" style="max-width: 350px;">
                <form action="items.php" method="GET" class="position-relative">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text" class="form-control ps-5 bg-light border-0 rounded-pill" name="search" 
                        placeholder="Filter products..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                </form>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="bg-light">
                    <th class="border-0 small ps-4">Product Details</th>
                    <th class="border-0 small">Category</th>
                    <th class="border-0 small text-center">Stock</th>
                    <th class="border-0 small">Price</th>
                    <th class="border-0 small text-center">Status</th>
                    <th class="border-0 small pe-4 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="py-4">
                                <i class="bi bi-box-seam fs-1 text-muted opacity-25"></i>
                                <h5 class="mt-3 fw-bold">No Products Found</h5>
                                <p class="text-muted small">Try searching for something else or add a new product.</p>
                                <a href="add-item.php" class="btn btn-primary rounded-pill px-4 mt-2">Add First Item</a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded-3 p-1 shadow-sm overflow-hidden" style="width: 50px; height: 50px;">
                                        <img src="../../assets/images/products/<?php echo $item['image_url'] ?: 'default.jpg'; ?>"
                                             class="w-100 h-100 object-fit-cover rounded-2"
                                             onerror="this.src='../../assets/images/products/default.jpg'">
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-bold small"><?php echo htmlspecialchars($item['item_name']); ?></p>
                                        <p class="mb-0 x-small text-muted">#<?php echo $item['id']; ?> | <?php echo htmlspecialchars($item['sku'] ?? 'NO-SKU'); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fw-medium px-2 py-1 x-small rounded-pill">
                                    <?php echo htmlspecialchars($item['category_name'] ?? 'Uncategorized'); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php
                                $status = 'success';
                                if ($item['stock'] == 0) $status = 'danger';
                                elseif ($item['stock'] < 10) $status = 'warning';
                                ?>
                                <div class="vstack align-items-center">
                                    <span class="fw-bold small"><?php echo $item['stock']; ?></span>
                                    <span class="x-small text-<?php echo $status; ?> fw-bold"><?php echo $item['stock'] == 0 ? 'Out' : ($item['stock'] < 10 ? 'Low' : 'In Stock'); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="vstack">
                                    <span class="fw-bold small text-primary">NPR <?php echo number_format($item['price'], 0); ?></span>
                                    <?php if ($item['discount_price']): ?>
                                        <span class="x-small text-muted text-decoration-line-through">NPR <?php echo number_format($item['discount_price'], 0); ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-<?php echo ($item['is_active'] ?? 1) ? 'success' : 'secondary'; ?> bg-opacity-10 text-<?php echo ($item['is_active'] ?? 1) ? 'success' : 'secondary'; ?> rounded-pill x-small fw-bold border border-<?php echo ($item['is_active'] ?? 1) ? 'success' : 'secondary'; ?> border-opacity-25">
                                    <?php echo ($item['is_active'] ?? 1) ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="btn-group shadow-sm rounded-3 overflow-hidden">
                                    <a href="edit-item.php?id=<?php echo $item['id']; ?>" class="btn btn-white btn-sm border" title="Edit">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </a>
                                    <a href="../product-detail.php?id=<?php echo $item['id']; ?>" class="btn btn-white btn-sm border" target="_blank" title="View">
                                        <i class="bi bi-eye text-info"></i>
                                    </a>
                                    <form action="delete-item.php" method="POST" class="d-inline" onsubmit="return confirm('Archive this product?');">
                                        <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                        <button type="submit" class="btn btn-white btn-sm border" title="Delete">
                                            <i class="bi bi-trash text-danger"></i>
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
    <div class="card-footer bg-white border-0 py-3 text-center">
        <p class="mb-0 text-muted small">Showing <?php echo count($items); ?> total items</p>
    </div>
</div>

<style>
    .x-small { font-size: 0.75rem; }
    .object-fit-cover { object-fit: cover; }
    .btn-white { background-color: #fff; color: #333; }
    .btn-white:hover { background-color: #f8f9fa; }
</style>

<?php require_once '../includes/footer.php'; ?>
