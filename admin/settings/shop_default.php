<?php
// admin/shop_default.php - Shop Settings Management
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shop_name = sanitize($conn, trim($_POST['shop_name'] ?? ''));
    $shop_address = sanitize($conn, trim($_POST['shop_address'] ?? ''));
    $whatsapp_number = sanitize($conn, trim($_POST['whatsapp_number'] ?? ''));
    $pan_number = sanitize($conn, trim($_POST['pan_number'] ?? ''));

    // Save settings
    set_setting($conn, 'shop_name', $shop_name);
    set_setting($conn, 'shop_address', $shop_address);
    set_setting($conn, 'whatsapp_number', $whatsapp_number);
    set_setting($conn, 'pan_number', $pan_number);

    $success = "Shop settings updated successfully!";
}

require_once '../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Shop Settings</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Shop Settings</li>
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
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white py-3 border-0">
                <h5 class="mb-0 small fw-bold text-uppercase tracking-wider">
                    <i class="bi bi-gear me-2"></i>Shop Default Settings
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Shop Name *</label>
                        <input type="text" name="shop_name" class="form-control rounded-3" required placeholder="e.g., Hamro Pustak Pasal" value="<?php echo htmlspecialchars(get_setting($conn, 'shop_name')); ?>">
                        <small class="text-muted">The name of your shop as displayed on the website</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Shop Address</label>
                        <textarea name="shop_address" class="form-control rounded-3" rows="3" placeholder="Full address of your shop"><?php echo htmlspecialchars(get_setting($conn, 'shop_address')); ?></textarea>
                        <small class="text-muted">Complete address for contact and delivery information</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" class="form-control rounded-3" placeholder="+977-XXXXXXXXXX" value="<?php echo htmlspecialchars(get_setting($conn, 'whatsapp_number')); ?>">
                        <small class="text-muted">WhatsApp number for customer inquiries (include country code)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">PAN Number</label>
                        <input type="text" name="pan_number" class="form-control rounded-3" placeholder="PAN-XXXXXXX" value="<?php echo htmlspecialchars(get_setting($conn, 'pan_number')); ?>">
                        <small class="text-muted">Tax identification number for billing purposes</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-save me-2"></i>Save Settings
                        </button>
                        <a href="index.php" class="btn btn-secondary py-3 rounded-4 shadow-sm">
                            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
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