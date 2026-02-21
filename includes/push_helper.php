<?php
// admin/includes/push_helper.php

function get_system_setting($key) {
    global $conn;
    $stmt = $conn->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        return $row['setting_value'];
    }
    return null;
}

function send_onesignal_notification($message, $url = null) {
    global $conn;
    
    $enabled = get_system_setting('push_enabled');
    if ($enabled !== '1') return false;
    
    $app_id = get_system_setting('onesignal_app_id');
    $api_key = get_system_setting('onesignal_api_key');
    
    if (empty($app_id) || empty($api_key)) return false;
    
    $content = array(
        "en" => $message
    );
    
    $fields = array(
        'app_id' => $app_id,
        'included_segments' => array('All'), // Send to all subscribed segments
        // In a real app, you might want a segment "Admins"
        'contents' => $content
    );
    
    if ($url) {
        // If it's a relative URL, make it absolute (assuming localhost for now, user to configure domain ideally)
        if (strpos($url, 'http') !== 0) {
            // Getting base URL logic roughly
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
            $host = $_SERVER['HTTP_HOST'];
            // This is a rough guess, best to have a BASE_URL setting
            $url = "$protocol://$host/hm/admin/$url"; 
        }
        $fields['url'] = $url;
    }
    
    $fields = json_encode($fields);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json; charset=utf-8',
        'Authorization: Basic ' . $api_key
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return $response;
}

/**
 * Sends a native Windows Desktop Notification (Toast)
 * Works ONLY if the server is running on the User's Windows Machine (Localhost)
 */
function send_local_windows_notification($title, $message) {
    if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') return false;

    // Escape characters for PowerShell
    $title = addslashes($title);
    $message = addslashes($message);
    
    // PowerShell script to create a system tray icon and show a balloon tip
    $ps_script = "
    [void] [System.Reflection.Assembly]::LoadWithPartialName('System.Windows.Forms');
    \$objNotifyIcon = New-Object System.Windows.Forms.NotifyIcon;
    \$objNotifyIcon.Icon = [System.Drawing.Icon]::ExtractAssociatedIcon('C:\\Windows\\System32\\cmd.exe');
    \$objNotifyIcon.BalloonTipIcon = 'Info';
    \$objNotifyIcon.BalloonTipTitle = '$title';
    \$objNotifyIcon.BalloonTipText = '$message';
    \$objNotifyIcon.Visible = \$True;
    \$objNotifyIcon.ShowBalloonTip(5000);
    Start-Sleep -s 6;
    \$objNotifyIcon.Dispose();
    ";

    // Minify script slightly for command line
    $ps_cmd = 'powershell -ExecutionPolicy Bypass -WindowStyle Hidden -Command "' . $ps_script . '"';
    
    // Run in background
    pclose(popen("start /B " . $ps_cmd, "r"));
    
    return true;
}

function send_system_notification($message, $url = null) {
    global $conn;
    
    $push_enabled = get_system_setting('push_enabled');
    $local_enabled = get_system_setting('local_notifications_enabled');
    
    // 1. External Push (OneSignal)
    if ($push_enabled === '1') {
        send_onesignal_notification($message, $url);
    }
    
    // 2. Local Desktop (Windows)
    if ($local_enabled === '1' || ($local_enabled === null && $_SERVER['SERVER_NAME'] === 'localhost')) {
        // Default to enabled on localhost if not explicitly set
        $title = "Hamro Pustak Admin";
        send_local_windows_notification($title, $message);
    }
}
?>
