<?php
// api/track_event.php
require_once '../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$type = $input['type'] ?? 'unknown';
$data = $input['data'] ?? [];

$message = '';
$link = null;

if ($type === 'whatsapp_click') {
    $item_name = $data['name'] ?? 'Unknown Item';
    $message = "User clicked WhatsApp to order: " . $item_name;
    $link = isset($data['id']) ? "product-detail.php?id=" . $data['id'] . "&type=" . ($data['item_type'] ?? 'item') : null;
} elseif ($type === 'registration') {
    $name = $data['name'] ?? 'New User';
    $email = $data['email'] ?? '';
    $message = "New User Registered: " . $name . " (" . $email . ")";
    $link = "users.php?search=" . urlencode($email);
} else {
    $message = "Event: " . $type;
}

if ($conn) {
    try {
        $stmt = $conn->prepare("INSERT INTO admin_notifications (type, message, link) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $type, $message, $link);
        $stmt->execute();

        // Push
        if (file_exists('../includes/push_helper.php')) {
            require_once '../includes/push_helper.php';
            send_system_notification($message, $link);
        }

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'DB connection failed']);
}
?>
