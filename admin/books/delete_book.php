<?php
// admin/delete_book.php
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        die("CSRF token validation failed.");
    }
    // Get image to delete
    $stmt = $conn->prepare("SELECT cover_image FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    
    if ($res) {
        // Delete from DB
        $del = $conn->prepare("DELETE FROM books WHERE id = ?");
        $del->bind_param("i", $id);
        
        if ($del->execute()) {
            // Delete image file if exists and not default
            if ($res['cover_image'] && $res['cover_image'] != 'default.jpg') {
                $path = '../../assets/images/books/' . $res['cover_image'];
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $_SESSION['flash_success'] = "Book deleted successfully.";
        } else {
            $_SESSION['flash_error'] = "Could not delete book.";
        }
    }
}

header("Location: books.php");
exit;
