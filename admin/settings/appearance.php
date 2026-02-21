<?php
/**
 * Appearance Settings - Theme Configuration
 */

require_once '../../includes/db.php';
require_once '../../includes/auth.php';

// Check admin access
if (!is_logged_in() || !is_admin()) {
    header('Location: ../login.php');
    exit;
}

$page_title = 'Appearance Settings - Admin';
$current_page = 'appearance.php';

$updates = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $theme = $_POST['theme'] ?? 'light';
    $sidebar_collapsed = isset($_POST['sidebar_collapsed']) ? '1' : '0';
    $compact_mode = isset($_POST['compact_mode']) ? '1' : '0';

    // Save settings
    $settings = [
        'theme' => $theme,
        'sidebar_collapsed' => $sidebar_collapsed,
        'compact_mode' => $compact_mode
    ];

    foreach ($settings as $key => $val) {
        $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $val, $val);
        $stmt->execute();
    }

    $updates = true;
    $_SESSION['flash_success'] = "Appearance settings saved successfully.";

    // Apply theme immediately
    if ($theme === 'dark') {
        $_SESSION['theme'] = 'dark';
    } elseif ($theme === 'light') {
        $_SESSION['theme'] = 'light';
    } // auto will use system preference
}

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">Appearance Settings</h2>
                    <p class="text-muted mb-0">Customize the look and feel of your admin panel</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8 col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0"><i class="bi bi-palette me-2"></i>Theme & Layout</h5>
                        </div>
                        <div class="card-body p-4">
                            <?php if ($updates): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle me-2"></i>Settings saved successfully!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <form method="POST">
                                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Theme</label>
                                    <p class="text-muted small mb-3">Choose your preferred color scheme</p>

                                    <div class="theme-options">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="theme" id="theme-light"
                                                   value="light" <?php echo (get_setting($conn, 'theme') === 'light') ? 'checked' : ''; ?>>
                                            <label class="form-check-label d-flex align-items-center" for="theme-light">
                                                <div class="theme-preview light-theme me-3"></div>
                                                <div>
                                                    <strong>Light</strong>
                                                    <div class="text-muted small">Clean and bright interface</div>
                                                </div>
                                            </label>
                                        </div>

                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="theme" id="theme-dark"
                                                   value="dark" <?php echo (get_setting($conn, 'theme') === 'dark') ? 'checked' : ''; ?>>
                                            <label class="form-check-label d-flex align-items-center" for="theme-dark">
                                                <div class="theme-preview dark-theme me-3"></div>
                                                <div>
                                                    <strong>Dark</strong>
                                                    <div class="text-muted small">Easy on the eyes in low light</div>
                                                </div>
                                            </label>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="theme" id="theme-auto"
                                                   value="auto" <?php echo (!get_setting($conn, 'theme') || get_setting($conn, 'theme') === 'auto') ? 'checked' : ''; ?>>
                                            <label class="form-check-label d-flex align-items-center" for="theme-auto">
                                                <div class="theme-preview auto-theme me-3"></div>
                                                <div>
                                                    <strong>Auto</strong>
                                                    <div class="text-muted small">Follow system preference</div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Layout Options</label>
                                    <p class="text-muted small mb-3">Customize the admin panel layout</p>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="sidebar_collapsed" id="sidebar_collapsed"
                                               value="1" <?php echo (get_setting($conn, 'sidebar_collapsed') === '1') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="sidebar_collapsed">
                                            <strong>Collapsed Sidebar</strong>
                                            <div class="text-muted small">Keep the sidebar collapsed by default</div>
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="compact_mode" id="compact_mode"
                                               value="1" <?php echo (get_setting($conn, 'compact_mode') === '1') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="compact_mode">
                                            <strong>Compact Mode</strong>
                                            <div class="text-muted small">Reduce spacing for more content on screen</div>
                                        </label>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save me-2"></i>Save Appearance Settings
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0"><i class="bi bi-eye me-2"></i>Preview</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="preview-container">
                                <div class="preview-header">
                                    <div class="preview-nav">
                                        <div class="preview-nav-item active">Dashboard</div>
                                        <div class="preview-nav-item">Books</div>
                                        <div class="preview-nav-item">Orders</div>
                                    </div>
                                    <div class="preview-actions">
                                        <div class="preview-action"></div>
                                        <div class="preview-action"></div>
                                    </div>
                                </div>
                                <div class="preview-content">
                                    <div class="preview-card">
                                        <div class="preview-card-header">Sample Card</div>
                                        <div class="preview-card-body">
                                            <div class="preview-text"></div>
                                            <div class="preview-text short"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.theme-options .form-check-label {
    cursor: pointer;
    padding: 0.75rem;
    border-radius: 8px;
    transition: background-color 0.2s;
}

.theme-options .form-check-label:hover {
    background-color: rgba(0,0,0,0.05);
}

.theme-preview {
    width: 40px;
    height: 40px;
    border-radius: 6px;
    border: 2px solid #e2e8f0;
    position: relative;
    overflow: hidden;
}

.theme-preview.light-theme {
    background: linear-gradient(135deg, #ffffff 50%, #f8fafc 50%);
}

.theme-preview.dark-theme {
    background: linear-gradient(135deg, #1e293b 50%, #0f172a 50%);
}

.theme-preview.auto-theme {
    background: linear-gradient(135deg, #ffffff 25%, #f8fafc 25%, #f8fafc 75%, #1e293b 75%);
}

.preview-container {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    background: white;
}

.preview-header {
    background: #f8fafc;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.preview-nav {
    display: flex;
    gap: 0.5rem;
}

.preview-nav-item {
    padding: 0.25rem 0.75rem;
    background: white;
    border-radius: 4px;
    font-size: 0.875rem;
    border: 1px solid #e2e8f0;
}

.preview-nav-item.active {
    background: #6366f1;
    color: white;
    border-color: #6366f1;
}

.preview-actions {
    display: flex;
    gap: 0.25rem;
}

.preview-action {
    width: 24px;
    height: 24px;
    background: #e2e8f0;
    border-radius: 4px;
}

.preview-content {
    padding: 1rem;
}

.preview-card {
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    overflow: hidden;
}

.preview-card-header {
    background: #f8fafc;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #e2e8f0;
    font-weight: 600;
    font-size: 0.875rem;
}

.preview-card-body {
    padding: 1rem;
}

.preview-text {
    height: 8px;
    background: #e2e8f0;
    border-radius: 4px;
    margin-bottom: 0.5rem;
}

.preview-text.short {
    width: 60%;
}
</style>

<script>
// Theme preview switching
document.querySelectorAll('input[name="theme"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const preview = document.querySelector('.preview-container');
        preview.className = 'preview-container ' + this.value + '-preview';
    });
});

// Apply current theme to preview
const currentTheme = '<?php echo get_setting($conn, 'theme') ?: 'auto'; ?>';
document.querySelector('.preview-container').classList.add(currentTheme + '-preview');
</script>

<?php include '../includes/footer.php'; ?>