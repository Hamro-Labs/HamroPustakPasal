<?php
/**
 * admin/process_add_book.php
 * Handles the processing of the add book form via AJAX.
 */
session_start();
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
require_admin();

header('Content-Type: application/json; charset=utf-8');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    // CSRF Check
    if (!isset($_POST['csrf_token']) || !validate_csrf_token($_POST['csrf_token'])) {
        throw new Exception("CSRF token validation failed.");
    }

    // 1. Sanitize & Validate Inputs
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $publisher_id = !empty($_POST['publisher_id']) ? (int)$_POST['publisher_id'] : null;
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    
    $price = !empty($_POST['price']) ? (float)$_POST['price'] : 0.0;
    $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : 0.0;
    $stock = !empty($_POST['stock']) ? (int)$_POST['stock'] : 100;
    
    $language = $_POST['language'] ?? 'Nepali';
    $edition = trim($_POST['edition'] ?? '2082');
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
    $cover_image = ''; // Default to empty string to avoid NULL errors
    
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
        } else {
            throw new Exception("Failed to save uploaded image.");
        }
    }

    // 3. Insert into Database
    // Schema based on edit_book.php: title, author, publisher_id, category_id, price, discount_price, stock, language, edition, description, search_keywords, cover_image
    $sql = "INSERT INTO books (title, author, publisher_id, category_id, price, discount_price, stock, language, edition, description, search_keywords, cover_image, priority)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("ssiiddisssssi",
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
        $priority
    );

    if ($stmt->execute()) {
        $new_id = $stmt->insert_id;
        echo json_encode(['success' => true, 'message' => 'Book added successfully!', 'id' => $new_id]);
    } else {
        throw new Exception("Database execution failed: " . $stmt->error);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
