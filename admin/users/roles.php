<?php
/**
 * User Roles & Permissions Management
 */

require_once '../../includes/db.php';
require_once '../../includes/auth.php';

// Check admin access
if (!is_logged_in() || !is_admin()) {
    header('Location: ../login.php');
    exit;
}

$page_title = 'User Roles & Permissions - Admin';
$current_page = 'roles.php';

// Get all users with their roles
$users = [];
$stmt = $conn->prepare("SELECT id, name, email, role, updated_at, created_at FROM users ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

// Available roles
$available_roles = ['admin', 'manager', 'staff', 'viewer'];

$updates = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }

    $action = $_POST['action'] ?? '';


    if ($action === 'update_role') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        $new_role = $_POST['role'] ?? '';

        if (!$user_id || !in_array($new_role, $available_roles)) {
            $errors[] = "Invalid user or role.";
        } else {
            // Prevent changing own role if not super admin
            if ($user_id == $_SESSION['user_id'] && $new_role !== 'admin') {
                $errors[] = "You cannot change your own admin role.";
            } else {
                $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
                $stmt->bind_param("si", $new_role, $user_id);
                if ($stmt->execute()) {
                    $updates = true;
                    $_SESSION['flash_success'] = "User role updated successfully.";
                    // Refresh page to show updates
                    header("Location: roles.php");
                    exit;
                } else {
                    $errors[] = "Failed to update user role.";
                }
            }
        }
    } elseif ($action === 'add_user') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';

        if (empty($name) || empty($email) || empty($password)) {
             $errors[] = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
             $errors[] = "Invalid email format.";
        } else {
             // Check email existence
             $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
             $stmt->bind_param("s", $email);
             $stmt->execute();
             if ($stmt->get_result()->num_rows > 0) {
                 $errors[] = "Email already exists.";
             } else {
                 $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                 $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                 $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
                 if ($stmt->execute()) {
                     $updates = true;
                     $_SESSION['flash_success'] = "User added successfully.";
                     header("Location: roles.php");
                     exit;
                 } else {
                     $errors[] = "Failed to create user.";
                 }
             }
        }
    } elseif ($action === 'delete_user') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        if ($user_id && $user_id != $_SESSION['user_id']) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            if ($stmt->execute()) {
                $updates = true;
                $_SESSION['flash_success'] = "User deleted successfully.";
                header("Location: roles.php");
                exit;
            } else {
                $errors[] = "Failed to delete user.";
            }
        } else {
             $errors[] = "Invalid delete request.";
        }
    }
}

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">User Roles & Permissions</h2>
                    <p class="text-muted mb-0">Manage user access levels and permissions</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-plus me-2"></i>Add User
                </button>
            </div>

            <!-- Role Information -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Role Permissions</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <thead>
                                        <tr>
                                            <th>Role</th>
                                            <th>Description</th>
                                            <th>Permissions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><span class="badge bg-danger">Admin</span></td>
                                            <td>Full system access</td>
                                            <td>All permissions including user management, settings, and system configuration</td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-warning">Manager</span></td>
                                            <td>Management access</td>
                                            <td>Can manage inventory, sales, purchases, and view reports</td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-info">Staff</span></td>
                                            <td>Staff access</td>
                                            <td>Can process sales, manage books, and view basic reports</td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-secondary">Viewer</span></td>
                                            <td>Read-only access</td>
                                            <td>Can only view data, no modification permissions</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users List -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0"><i class="bi bi-people me-2"></i>System Users</h5>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION['flash_success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i><?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                    <th>Last Login</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-3" style="width: 40px; height: 40px; font-size: 0.875rem;">
                                                    <?php echo strtoupper(substr($user['name'], 0, 2)); ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php
                                                echo match($user['role']) {
                                                    'admin' => 'danger',
                                                    'manager' => 'warning',
                                                    'staff' => 'info',
                                                    default => 'secondary'
                                                };
                                            ?>">
                                                <?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td><?php echo $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : 'Never'; ?></td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <button class="dropdown-item" onclick="editUserRole(<?php echo $user['id']; ?>, '<?php echo $user['role']; ?>', '<?php echo htmlspecialchars($user['name']); ?>')">
                                                            <i class="bi bi-pencil me-2"></i>Change Role
                                                        </button>
                                                    </li>
                                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item text-danger" onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')">
                                                                <i class="bi bi-trash me-2"></i>Delete User
                                                            </button>
                                                        </li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRoleModalLabel">Change User Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="action" value="update_role">
                    <input type="hidden" name="user_id" id="edit_user_id">

                    <p>Change role for: <strong id="edit_user_name"></strong></p>

                    <div class="mb-3">
                        <label for="edit_role" class="form-label">New Role</label>
                        <select class="form-select" name="role" id="edit_role" required>
                            <?php foreach ($available_roles as $role): ?>
                                <option value="<?php echo $role; ?>"><?php echo ucfirst($role); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="action" value="add_user">
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="John Doe">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="user@example.com">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Initial Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6" placeholder="******">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <?php foreach($available_roles as $r): ?>
                                <option value="<?= $r ?>"><?= ucfirst($r) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    border-radius: 50%;
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    flex-shrink: 0;
}
</style>

<script>
function editUserRole(userId, currentRole, userName) {
    document.getElementById('edit_user_id').value = userId;
    document.getElementById('edit_user_name').textContent = userName;
    document.getElementById('edit_role').value = currentRole;

    const modal = new bootstrap.Modal(document.getElementById('editRoleModal'));
    modal.show();
}

function deleteUser(userId, userName) {
    if (confirm(`Are you sure you want to delete user "${userName}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.style.display = 'none';
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = 'csrf_token';
        csrf.value = '<?php echo generate_csrf_token(); ?>';
        form.appendChild(csrf);

        const act = document.createElement('input');
        act.type = 'hidden';
        act.name = 'action';
        act.value = 'delete_user';
        form.appendChild(act);

        const uid = document.createElement('input');
        uid.type = 'hidden';
        uid.name = 'user_id';
        uid.value = userId;
        form.appendChild(uid);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include '../includes/footer.php'; ?>