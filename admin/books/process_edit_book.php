<?php
/**
 * admin/process_edit_book.php
 * Handles the processing of the edit book form.
 */
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        throw new Exception("CSRF token validation failed.");
    }

    // Get book ID
    $book_id = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;
    if (!$book_id) {
        throw new Exception("Book ID is required.");
    }

    // Verify book exists
    $check_stmt = $conn->prepare("SELECT id, cover_image FROM books WHERE id = ? AND deleted_at IS NULL");
    $check_stmt->bind_param('i', $book_id);
    $check_stmt->execute();
    $existing_book = $check_stmt->get_result()->fetch_assoc();

    if (!$existing_book) {
        throw new Exception("Book not found.");
    }

    // 1. Sanitize & Validate Inputs
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $publisher_id = !empty($_POST['publisher_id']) ? (int)$_POST['publisher_id'] : null;
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;

    $price = !empty($_POST['price']) ? (float)$_POST['price'] : 0.0;
    $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : 0.0;
    $stock = !empty($_POST['stock']) ? (int)$_POST['stock'] : 0;

    $language = $_POST['language'] ?? 'Nepali';
    $edition = trim($_POST['edition'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $search_keywords = trim($_POST['search_keywords'] ?? '');
    $priority = (int)($_POST['priority'] ?? 0);

    // Validation
    if (empty($title)) throw new Exception("Book title is required.");
    if (empty($author)) throw new Exception("Author name is required.");
    if (empty($publisher_id)) throw new Exception("Publisher is required.");
    if (empty($category_id)) throw new Exception("Sub Category is required.");
    if ($price < 0) throw new Exception("Price cannot be negative.");

    // 2. Handle Image Upload
    $cover_image = $existing_book['cover_image']; // Keep existing image by default

    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            throw new Exception("Invalid image format. Allowed: JPG, PNG, WEBP.");
        }

        // Ensure directory exists
        $uploadDir = '../../assets/images/books/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newFilename = uniqid('book_') . '.' . $ext;
        $destPath = $uploadDir . $newFilename;

        if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $destPath)) {
            $cover_image = $newFilename;

            // Delete old image if it exists and is different
            if (!empty($existing_book['cover_image']) && $existing_book['cover_image'] !== $cover_image) {
                $oldPath = $uploadDir . $existing_book['cover_image'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        } else {
            throw new Exception("Failed to save uploaded image.");
        }
    }

    // 3. Update Database
    $sql = "UPDATE books SET
                title = ?,
                author = ?,
                publisher_id = ?,
                category_id = ?,
                price = ?,
                discount_price = ?,
                stock = ?,
                language = ?,
                edition = ?,
                description = ?,
                search_keywords = ?,
                cover_image = ?,
                priority = ?,
                updated_at = CURRENT_TIMESTAMP()
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssiiddisssssii",
        $title,
        $author,
        $publisher_id,
        $category_id,
        $price,
        $discount_price,
        $stock,
        $language,
        $edition,
        $description,
        $search_keywords,
        $cover_image,
        $priority,
        $book_id
    );

    if ($stmt->execute()) {
        // Success: Redirect back to edit page with success message
        header("Location: edit_book.php?id=$book_id&status=success");
        exit;
    } else {
        throw new Exception("Database execution failed: " . $stmt->error);
    }

} catch (Exception $e) {
    // Failure: Redirect back with error
    $book_id = $_POST['book_id'] ?? 0;
    $errorMsg = urlencode($e->getMessage());
    header("Location: edit_book.php?id=$book_id&status=error&message=$errorMsg");
    exit;
}
?>