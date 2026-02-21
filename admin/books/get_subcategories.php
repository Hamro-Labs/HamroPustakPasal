<?php
/**
 * API to fetch subcategories based on parent category ID
 */
ob_start();

// Set JSON header first
header('Content-Type: application/json; charset=utf-8');

try {
    // Include database connection
    require_once __DIR__ . '/../../includes/db.php';

    // Clear any output from included files
    ob_clean();

    // Get parent ID from request
    $parent_id = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : 0;

    if ($parent_id > 0) {
        $stmt = $conn->prepare("SELECT id, name FROM book_categories WHERE parent_id = ? AND is_active = 1 ORDER BY sort_order ASC, name ASC");
        
        if (!$stmt) {
            throw new Exception("Database prepare statement failed: " . $conn->error);
        }

        $stmt->bind_param("i", $parent_id);
        
        if (!$stmt->execute()) {
            throw new Exception("Execute failed: " . $stmt->error);
        }

        $result = $stmt->get_result();
        
        $options = '<option value="">Select Sub Category</option>';
        $count = 0;
        
        while ($row = $result->fetch_assoc()) {
            $options .= '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
            $count++;
        }

        if ($count > 0) {
            echo json_encode([
                'success' => true, 
                'options' => $options,
                'count' => $count
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => 'No subcategories found for this category.',
                'options' => $options
            ]);
        }
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Invalid or missing parent category ID.'
        ]);
    }

} catch (Exception $e) {
    // Clear any output before sending error
    if (ob_get_length()) ob_clean();
    
    echo json_encode([
        'success' => false, 
        'message' => 'System Error: ' . $e->getMessage()
    ]);
}

// End buffering and flush
ob_end_flush();
exit;
