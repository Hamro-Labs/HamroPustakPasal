<?php
/**
 * API: Wishlist
 * Add/remove items from wishlist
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
        $response['message'] = 'Please login';
        echo json_encode($response);
        exit;
    }
    
    $user_id = get_current_user_id();
    $action = isset($_GET['action']) ? $_GET['action'] : 'toggle';
    $item_id = (int)($_GET['item_id'] ?? 0);
    $type = $_GET['type'] ?? 'item';
    
    if ($item_id <= 0) {
        $response['message'] = 'Invalid product';
        echo json_encode($response);
        exit;
    }
    
    switch ($action) {
        case 'add':
            add_to_wishlist($conn, $user_id, $item_id, $type);
            $response['success'] = true;
            $response['message'] = 'Added to wishlist';
            $response['in_wishlist'] = true;
            break;
            
        case 'remove':
            remove_from_wishlist($conn, $user_id, $item_id, $type);
            $response['success'] = true;
            $response['message'] = 'Removed from wishlist';
            $response['in_wishlist'] = false;
            break;
            
        case 'toggle':
            $in_wishlist = is_in_wishlist($conn, $user_id, $item_id, $type);
            if ($in_wishlist) {
                remove_from_wishlist($conn, $user_id, $item_id, $type);
                $response['message'] = 'Removed from wishlist';
            } else {
                add_to_wishlist($conn, $user_id, $item_id, $type);
                $response['message'] = 'Added to wishlist';
            }
            $response['success'] = true;
            $response['in_wishlist'] = !$in_wishlist;
            break;
            
        case 'get':
            $items = get_wishlist_items($conn, $user_id);
            $response['success'] = true;
            $response['data'] = $items;
            break;
            
        default:
            $response['message'] = 'Invalid action';
    }
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
