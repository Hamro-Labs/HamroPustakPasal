<?php
/**
 * admin/users.php - User Management (Customers & Administrators)
 */
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

require_admin();

$success = $_GET['msg'] ?? '';
$status = $_GET['status'] ?? '';

// Handle Role Toggle (POST)
if (isset($_POST['toggle_role']) && isset($_POST['id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $id = (int)$_POST['id'];
    $new_role = $_POST['toggle_role'] === 'admin' ? 'admin' : 'user';
    
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $new_role, $id);
    if ($stmt->execute()) {
        header("Location: users.php?msg=User role updated successfully&status=success");
        exit;
    }
}

// Handle Status Toggle (POST)
if (isset($_POST['toggle_status']) && isset($_POST['id'])) {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $id = (int)$_POST['id'];
    $new_status = (int)$_POST['toggle_status'];
    
    $stmt = $conn->prepare("UPDATE users SET is_active = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_status, $id);
    if ($stmt->execute()) {
        header("Location: users.php?msg=User status updated successfully&status=success");
        exit;
    }
}

// Fetch Users with optional filtering
$role_filter = $_GET['role'] ?? '';
$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM users WHERE 1=1";
$params = [];
$types = "";

if ($role_filter) {
    $sql .= " AND role = ?";
    $params[] = $role_filter;
    $types .= "s";
}

if ($search) {
    $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}

$sql .= " ORDER BY (CASE WHEN role = 'admin' THEN 0 ELSE 1 END) ASC, created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-1">User Registrations</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary shadow-sm rounded-pill px-4" onclick="window.location.reload()">
                <i class="bi bi-arrow-clockwise me-2"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
        <?php
        $total_users = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
        $active_users = $conn->query("SELECT COUNT(*) FROM users WHERE is_active = 1")->fetch_row()[0];
        $admin_users = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetch_row()[0];
        $new_today = $conn->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()")->fetch_row()[0];
        ?>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-primary text-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 opacity-75 small fw-bold text-uppercase">Total Users</p>
                        <h3 class="mb-0 fw-bold"><?php echo $total_users; ?></h3>
                    </div>
                    <div class="fs-1 opacity-25"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-success text-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 opacity-75 small fw-bold text-uppercase">Active Now</p>
                        <h3 class="mb-0 fw-bold"><?php echo $active_users; ?></h3>
                    </div>
                    <div class="fs-1 opacity-25"><i class="bi bi-person-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-warning text-dark">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 opacity-75 small fw-bold text-uppercase">Admins</p>
                        <h3 class="mb-0 fw-bold"><?php echo $admin_users; ?></h3>
                    </div>
                    <div class="fs-1 opacity-25"><i class="bi bi-shield-lock"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-info text-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 opacity-75 small fw-bold text-uppercase">New Today</p>
                        <h3 class="mb-0 fw-bold"><?php echo $new_today; ?></h3>
                    </div>
                    <div class="fs-1 opacity-25"><i class="bi bi-person-plus"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Search User</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" 
                               placeholder="Name, email or phone..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Filter by Role</label>
                    <select name="role" class="form-select bg-light border-0">
                        <option value="">All Roles</option>
                        <option value="user" <?php echo $role_filter === 'user' ? 'selected' : ''; ?>>Customer (User)</option>
                        <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                    </select>
                </div>
                <div class="col-md-5 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 rounded-pill">Apply Filters</button>
                    <a href="users.php" class="btn btn-light px-4 rounded-pill border-0">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">User</th>
                        <th class="py-3">Contact</th>
                        <th class="py-3">Role</th>
                        <th class="py-3">Joined Date</th>
                        <th class="py-3">Status</th>
                        <th class="pe-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="../../assets/images/empty-cart.png" alt="Empty" style="width: 120px; opacity: 0.5;">
                                <p class="text-muted mt-3">No users found matching your criteria.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-box">
                                            <?php if ($user['profile_image']): ?>
                                                <img src="../<?php echo $user['profile_image']; ?>" class="rounded-circle" width="45" height="45" onerror="this.src='../../assets/images/profile/default.png'">
                                            <?php else: ?>
                                                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                                                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($user['name']); ?></div>
                                            <small class="text-muted">ID: #USR-<?php echo $user['id']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small"><i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($user['email']); ?></div>
                                    <div class="small"><i class="bi bi-telephone me-2"></i><?php echo htmlspecialchars($user['phone'] ?: 'N/A'); ?></div>
                                </td>
                                <td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-25 px-3 rounded-pill">
                                            <i class="bi bi-shield-check me-1"></i> Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-info-subtle text-info border border-info border-opacity-25 px-3 rounded-pill">
                                            <i class="bi bi-person me-1"></i> Customer
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                </td>
                                <td>
                                    <?php if ($user['is_active']): ?>
                                        <span class="badge bg-success-subtle text-success border border-success border-opacity-25 px-3 rounded-pill">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-25 px-3 rounded-pill">Suspended</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm me-1" title="View Profile">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <div class="dropdown d-inline">
                                            <button class="btn btn-light btn-sm rounded-circle shadow-sm" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg small rounded-4 mt-2">
                                                <?php if ($user['role'] === 'user'): ?>
                                                    <li>
                                                        <form action="users.php" method="POST" class="dropdown-item p-0">
                                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                            <input type="hidden" name="toggle_role" value="admin">
                                                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                            <button type="submit" class="btn btn-link w-100 text-start text-dark text-decoration-none py-2 px-3"><i class="bi bi-shield-plus me-2 text-warning"></i> Make Admin</button>
                                                        </form>
                                                    </li>
                                                <?php else: ?>
                                                    <li>
                                                        <form action="users.php" method="POST" class="dropdown-item p-0">
                                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                            <input type="hidden" name="toggle_role" value="user">
                                                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                            <button type="submit" class="btn btn-link w-100 text-start text-dark text-decoration-none py-2 px-3"><i class="bi bi-person-dash me-2 text-secondary"></i> Revoke Admin</button>
                                                        </form>
                                                    </li>
                                                <?php endif; ?>
                                                
                                                <li><hr class="dropdown-divider opacity-50"></li>
                                                
                                                <?php if ($user['is_active']): ?>
                                                    <li>
                                                        <form action="users.php" method="POST" class="dropdown-item p-0">
                                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                            <input type="hidden" name="toggle_status" value="0">
                                                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                            <button type="submit" class="btn btn-link w-100 text-start text-danger text-decoration-none py-2 px-3"><i class="bi bi-person-x me-2"></i> Suspend User</button>
                                                        </form>
                                                    </li>
                                                <?php else: ?>
                                                    <li>
                                                        <form action="users.php" method="POST" class="dropdown-item p-0">
                                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                                            <input type="hidden" name="toggle_status" value="1">
                                                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                            <button type="submit" class="btn btn-link w-100 text-start text-success text-decoration-none py-2 px-3"><i class="bi bi-person-check me-2"></i> Activate User</button>
                                                        </form>
                                                    </li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .avatar-box { flex-shrink: 0; }
    .bg-primary-subtle { background-color: rgba(99, 102, 241, 0.1); }
    .bg-success-subtle { background-color: rgba(16, 185, 129, 0.1); }
    .bg-warning-subtle { background-color: rgba(245, 158, 11, 0.1); }
    .bg-info-subtle { background-color: rgba(14, 165, 233, 0.1); }
    .bg-danger-subtle { background-color: rgba(239, 68, 68, 0.1); }
    
    .dropdown-menu { min-width: 180px; }
    .dropdown-item:hover { background-color: #f8fafc; }
    
    .table-hover tbody tr:hover { background-color: #fcfdfe; }
</style>

<?php if ($success): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: '<?php echo $status === 'success' ? 'success' : 'error'; ?>',
        title: '<?php echo $status === 'success' ? 'Success' : 'Error'; ?>',
        text: '<?php echo $success; ?>',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
</script>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
