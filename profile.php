<?php
/**
 * Hamro Pustak - User Profile
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';

require_login();

$user_id = get_current_user_id();
$user = get_user_by_id($conn, $user_id);

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'phone' => $_POST['phone'],
        'address' => $_POST['address']
    ];
    
    $update = update_user_profile($conn, $user_id, $data);
    if ($update['success']) {
        $success_msg = 'Profile updated successfully!';
        $user = get_user_by_id($conn, $user_id); // Refresh data
    } else {
        $error_msg = $update['message'] ?? 'Failed to update profile.';
    }
}

require_once 'includes/header.php';
?>

<div class="profile-page py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-primary py-4 text-center">
                        <div class="profile-avatar-wrapper mx-auto mb-3">
                            <i class="bi bi-person-circle display-1 text-white opacity-75"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-0"><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p class="text-white-50 small mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="profile.php" class="list-group-item list-group-item-action active py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-person fs-5"></i> My Profile
                            </a>
                            <a href="orders.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-box-seam fs-5"></i> My Orders
                            </a>
                            <a href="wishlist.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-heart fs-5"></i> Wishlist
                            </a>
                            <a href="logout.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3 text-danger">
                                <i class="bi bi-box-arrow-right fs-5"></i> Sign Out
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="fw-bold mb-4">Personal Information</h2>
                        
                        <?php if ($success_msg): ?>
                            <div class="alert alert-success border-0 small mb-4" role="alert">
                                <i class="bi bi-check-circle me-2"></i> <?php echo $success_msg; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error_msg): ?>
                            <div class="alert alert-danger border-0 small mb-4" role="alert">
                                <i class="bi bi-exclamation-circle me-2"></i> <?php echo $error_msg; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Full Name</label>
                                    <input type="text" name="name" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
                                    <input type="email" class="form-control rounded-3 py-2 bg-light" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                                    <div class="form-text small">Email cannot be changed.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($user['phone'] ?? $user['phone_number']); ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Delivery Address</label>
                                    <textarea name="address" class="form-control rounded-3 py-2" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-12 pt-3">
                                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                        Update Profile
                                    </button>
                                </div>
                            </div>
                        </form>

                        <hr class="my-5">

                        <h4 class="fw-bold mb-4">Security</h4>
                        <div class="bg-light p-4 rounded-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <div class="fw-bold">Password</div>
                                <div class="small text-muted">Change your current password to a new one.</div>
                            </div>
                            <a href="change-password.php" class="btn btn-outline-dark rounded-pill px-4 btn-sm fw-bold">
                                Change Password
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>