<?php
// admin/get_subcategories.php - AJAX loader for item subcategories
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

// Ensure only admins can access
if (!is_logged_in() || !is_admin()) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

if ($category_id <= 0) {
    echo '<option value="">Select Sub Category</option>';
    exit;
}

$subcategories = get_subcategories($conn, $category_id);

echo '<option value="">Select Sub Category</option>';
foreach ($subcategories as $sub) {
    echo '<option value="' . $sub['id'] . '">' . htmlspecialchars($sub['subcategory_name']) . '</option>';
}
