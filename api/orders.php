<?php
/**
 * API: Orders
 * Order tracking and management
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';
require_once '../includes/auth.php';

$response = ['success' => false, 'message' => ''];

try {
    $action = isset($_GET['action']) ? $_GET['action'] : 'track';
    
    switch ($action) {
        case 'track':
            $order_number = sanitize($conn, ($_GET['order_number'] ?? ''));
            
            if (empty($order_number)) {
                $response['message'] = 'Order number required';
                echo json_encode($response);
                exit;
            }
            
            // Allow tracking by anyone with order number
            $order = $conn->query("SELECT * FROM orders WHERE order_number = '$order_number'")->fetch_assoc();
            
            if ($order) {
                $order['items'] = $conn->query("SELECT * FROM order_items WHERE order_id = {$order['id']}")->fetch_all(MYSQLI_ASSOC);
                $response['success'] = true;
                $response['order'] = $order;
            } else {
                $response['message'] = 'Order not found';
            }
            break;
            
        case 'my-orders':
            require_login();
            $user_id = get_current_user_id();
            $orders = get_user_orders($conn, $user_id);
            $response['success'] = true;
            $response['data'] = $orders;
            break;
            
        case 'cancel':
            require_login();
            $user_id = get_current_user_id();
            $order_id = (int)($_POST['order_id'] ?? 0);
            
            $order = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id")->fetch_assoc();
            
            if ($order && $order['status'] === 'pending') {
                update_order_status($conn, $order_id, 'cancelled');
                $response['success'] = true;
                $response['message'] = 'Order cancelled';
            } else {
                $response['message'] = 'Cannot cancel this order';
            }
            break;
            
        default:
            $response['message'] = 'Invalid action';
    }
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
