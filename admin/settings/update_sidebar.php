<!-- Create a separate file: update_sidebar_state.php -->
<?php

// update_sidebar_state.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $collapsed = isset($_POST['collapsed']) ? (int)$_POST['collapsed'] : 0;
    $_SESSION['sidebar_collapsed'] = $collapsed;
    echo json_encode(['success' => true]);
    exit;
}

?>