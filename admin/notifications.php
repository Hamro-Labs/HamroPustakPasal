<?php
// admin/notifications.php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_admin();

// Handle Actions
if (isset($_POST['mark_all_read'])) {
    $conn->query("UPDATE admin_notifications SET is_read = 1 WHERE is_read = 0");
    $_SESSION['flash_success'] = "All notifications marked as read.";
    header("Location: notifications.php");
    exit;
}

if (isset($_POST['delete_all'])) {
    $conn->query("DELETE FROM admin_notifications");
    $_SESSION['flash_success'] = "All notifications cleared.";
    header("Location: notifications.php");
    exit;
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Fetch
$total = $conn->query("SELECT COUNT(*) as cnt FROM admin_notifications")->fetch_assoc()['cnt'];
$pages = ceil($total / $limit);

$result = $conn->query("SELECT * FROM admin_notifications ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
$notifications = $result->fetch_all(MYSQLI_ASSOC);

require_once 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Notifications</h2>
            <p class="text-muted small mb-0">Stay updated with system activities.</p>
        </div>
        <div class="d-flex gap-2">
            <form method="POST" onsubmit="return confirm('Mark all as read?');">
                <button type="submit" name="mark_all_read" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-check-all me-1"></i>Mark All Read
                </button>
            </form>
            <form method="POST" onsubmit="return confirm('Clear all notifications? This cannot be undone.');">
                <button type="submit" name="delete_all" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i>Clear All
                </button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <?php if (empty($notifications)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-bell-slash display-4 text-muted opacity-25 mb-3"></i>
                    <p class="text-muted">No notifications found.</p>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($notifications as $notif): ?>
                        <?php 
                            $icon = 'bi-bell';
                            $color = 'primary';
                            switch($notif['type']) {
                                case 'order': $icon = 'bi-cart-check'; $color = 'success'; break;
                                case 'registration': $icon = 'bi-person-plus'; $color = 'info'; break;
                                case 'alert': $icon = 'bi-exclamation-circle'; $color = 'danger'; break;
                                case 'info': $icon = 'bi-info-circle'; $color = 'secondary'; break;
                            }
                        ?>
                        <div class="list-group-item p-4 d-flex gap-3 align-items-start <?php echo $notif['is_read'] ? '' : 'bg-light'; ?>">
                            <div class="rounded-circle p-2 bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> shrink-0">
                                <i class="bi <?php echo $icon; ?>"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h6 class="mb-0 fw-bold <?php echo $notif['is_read'] ? 'fw-normal' : ''; ?>">
                                        <?php echo ucfirst($notif['type']); ?>
                                    </h6>
                                    <small class="text-muted">
                                        <?php echo date('M d, Y h:i A', strtotime($notif['created_at'])); ?>
                                    </small>
                                </div>
                                <p class="mb-2 text-dark <?php echo $notif['is_read'] ? 'text-muted' : ''; ?>">
                                    <?php echo htmlspecialchars($notif['message']); ?>
                                </p>
                                <?php if ($notif['link']): ?>
                                    <a href="<?php echo htmlspecialchars($notif['link']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        View Details <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($pages > 1): ?>
            <div class="card-footer bg-white py-3">
                <!-- Simple pagination logic -->
                <nav>
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                        </li>
                        <?php for($i = 1; $i <= $pages; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo $page >= $pages ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
