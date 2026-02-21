<?php
/**
 * API: Reviews
 * Add and manage product reviews
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';
require_once '../includes/auth.php';

$response = ['success' => false, 'message' => ''];

try {
    if (!is_logged_in()) {
        $response['message'] = 'Please login to submit review';
        echo json_encode($response);
        exit;
    }
    
    $user_id = get_current_user_id();
    $action = isset($_GET['action']) ? $_GET['action'] : 'add';
    
    switch ($action) {
        case 'add':
            $item_id = (int)($_POST['item_id'] ?? 0);
            $rating = (int)($_POST['rating'] ?? 0);
            $title = sanitize($conn, ($_POST['title'] ?? ''));
            $review_text = sanitize($conn, ($_POST['review'] ?? ''));
            
            if ($item_id <= 0 || $rating < 1 || $rating > 5) {
                $response['message'] = 'Invalid input';
                break;
            }
            
            if (add_review($conn, $item_id, $user_id, $rating, $title, $review_text)) {
                $response['success'] = true;
                $response['message'] = 'Review submitted successfully';
            } else {
                $response['message'] = 'You have already reviewed this product';
            }
            break;
            
        case 'get':
            $item_id = (int)($_GET['item_id'] ?? 0);
            if ($item_id > 0) {
                $reviews = get_reviews($conn, $item_id);
                $avg_rating = get_item_avg_rating($conn, $item_id);
                $response['success'] = true;
                $response['data'] = [
                    'reviews' => $reviews,
                    'avg_rating' => $avg_rating['avg_rating'] ?? 0,
                    'review_count' => $avg_rating['review_count'] ?? 0
                ];
            }
            break;
            
        default:
            $response['message'] = 'Invalid action';
    }
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
