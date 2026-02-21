<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Admin Tester';
$_SESSION['user_email'] = 'admin@example.com';
$_SESSION['user_role'] = 'admin';
$_SESSION['logged_in_at'] = time();

header("Location: admin/add_book.php");
exit;
?>
