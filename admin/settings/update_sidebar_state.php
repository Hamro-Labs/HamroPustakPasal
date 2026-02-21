<?php
// admin/update_sidebar_state.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../../includes/auth.php';
require_admin();

if (isset($_POST['collapsed'])) {
    $_SESSION['sidebar_collapsed'] = ($_POST['collapsed'] === '1');
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'collapsed' => $_SESSION['sidebar_collapsed']]);
    exit;
}

header('HTTP/1.1 400 Bad Request');
echo json_encode(['status' => 'error', 'message' => 'Missing collapsed parameter']);
exit;
