<?php
/**
 * Settings Page
 */

require_once '../../includes/db.php';
require_once '../../includes/auth.php';


// Check admin access
require_admin();

$page_title = 'Settings - Admin';
$current_page = 'settings.php';


$updates = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $settings = [
        'shop_name' => $_POST['shop_name'] ?? '',
        'shop_pan' => $_POST['shop_pan'] ?? '',
        'onesignal_app_id' => $_POST['onesignal_app_id'],
        'onesignal_api_key' => $_POST['onesignal_api_key'],
        'push_enabled' => isset($_POST['push_enabled']) ? '1' : '0',
        'local_notifications_enabled' => isset($_POST['local_notifications_enabled']) ? '1' : '0'
    ];
    
    foreach ($settings as $key => $val) {
        $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $val, $val);
        $stmt->execute();
    }
    $updates = true;
    $_SESSION['flash_success'] = "Settings saved successfully.";
}

// Fetch current values

$app_id = get_setting($conn, 'onesignal_app_id');
$api_key = get_setting($conn, 'onesignal_api_key');
$push_enabled = get_setting($conn, 'push_enabled');

include '../includes/header.php';
?>

<!-- Your page content here -->
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-gear me-2"></i>Settings</h1>
        <p class="text-muted mb-0">Configure system settings and preferences</p>
    </div>
    <button class="btn btn-outline-secondary sidebar-collapse-btn d-none d-lg-block" id="sidebarCollapseBtn">
        <i class="bi bi-layout-sidebar-inset"></i>
    </button>
</div>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">System Settings</h2>
    </div>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-shop me-2"></i>Shop Details</h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-4">
                        Configure your shop name and PAN number for official documents and printouts.
                    </p>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <div class="mb-3">
                            <label for="shop_name" class="form-label">Shop Name (दुकानको नाम)</label>
                            <input type="text" class="form-control" id="shop_name" name="shop_name" value="<?php echo htmlspecialchars(get_setting($conn, 'shop_name') ?: 'हाम्रो पुस्तक पसल'); ?>" placeholder="Enter shop name">
                        </div>

                        <div class="mb-3">
                            <label for="shop_pan" class="form-label">PAN Number (PAN नम्बर)</label>
                            <input type="text" class="form-control" id="shop_pan" name="shop_pan" value="<?php echo htmlspecialchars(get_setting($conn, 'shop_pan') ?: '617376679'); ?>" placeholder="Enter PAN number">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-2"></i> Save Shop Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>

               
                <div class="card-body p-4">
                    <?php if ($updates): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Settings saved successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    
            </div>
        </div>
    </div>
</div>

</div>

<?php include '../includes/footer.php'; ?>
