<?php
// api/whatsapp_webhook.php - WhatsApp Business API Webhook
require_once '../includes/db.php';

// Verify webhook (for WhatsApp Business API)
if (isset($_GET['hub_verify_token'])) {
    // Verify token from config
    if (!defined('WHATSAPP_API_TOKEN')) {
        require_once '../includes/config.php';
    }
    $verify_token = WHATSAPP_API_TOKEN;

    if ($_GET['hub_verify_token'] === $verify_token) {
        echo $_GET['hub_challenge'];
        exit;
    } else {
        http_response_code(403);
        exit;
    }
}

// Handle incoming messages
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    exit;
}

// Log the webhook for debugging
file_put_contents('../logs/whatsapp_webhook.log', date('Y-m-d H:i:s') . ' - ' . json_encode($input) . PHP_EOL, FILE_APPEND);

if (isset($input['entry'])) {
    foreach ($input['entry'] as $entry) {
        if (isset($entry['changes'])) {
            foreach ($entry['changes'] as $change) {
                if (isset($change['value']['messages'])) {
                    foreach ($change['value']['messages'] as $message) {
                        $sender = $message['from'];
                        $message_text = '';

                        if (isset($message['text'])) {
                            $message_text = $message['text']['body'];
                        } elseif (isset($message['image'])) {
                            $message_text = '[Image] ' . ($message['image']['caption'] ?? '');
                        } elseif (isset($message['document'])) {
                            $message_text = '[Document] ' . ($message['document']['caption'] ?? $message['document']['filename'] ?? '');
                        } elseif (isset($message['audio'])) {
                            $message_text = '[Audio message]';
                        } elseif (isset($message['video'])) {
                            $message_text = '[Video] ' . ($message['video']['caption'] ?? '');
                        } else {
                            $message_text = '[Unsupported message type]';
                        }

                        // Skip if empty message
                        if (empty(trim($message_text))) {
                            continue;
                        }

                        // Save to database
                        $stmt = $conn->prepare("INSERT INTO whatsapp_messages (sender_number, message) VALUES (?, ?)");
                        $stmt->bind_param("ss", $sender, $message_text);
                        if($stmt->execute()) {
                            // Notification
                            try {
                                $new_msg_id = $conn->insert_id;
                                $n_type = 'whatsapp';
                                $n_msg = "New WhatsApp Message from $sender"; // Webhook usually gives number
                                $n_link = "whatsapp_messages.php?id=" . $new_msg_id;
                                
                                $n_stmt = $conn->prepare("INSERT INTO admin_notifications (type, message, link, created_at) VALUES (?, ?, ?, NOW())");
                                $n_stmt->bind_param("sss", $n_type, $n_msg, $n_link);
                                $n_stmt->execute();
                                
                                require_once '../includes/push_helper.php';
                                send_system_notification($n_msg, $n_link);
                            } catch (Exception $e) {}
                        }
                    }
                }
            }
        }
    }
}

http_response_code(200);
echo 'OK';
?>