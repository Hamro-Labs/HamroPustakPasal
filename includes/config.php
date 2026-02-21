<?php
// includes/config.php
date_default_timezone_set('Asia/Kathmandu');

/**
 * LOGIC TO LOAD .ENV FILE
 */
function loadEnv($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

loadEnv(__DIR__ . '/../.env');

/**
 * APPLICATION CONFIGURATION
 */

// 1. Google Gemini API Key
define('GEMINI_API_KEY_CONST', getenv('GEMINI_API_KEY') ?: 'YOUR_API_KEY_HERE');

// 2. Application Settings
define('APP_NAME', getenv('APP_NAME') ?: 'Hamro Pustak Pasal');
define('APP_URL', getenv('APP_URL') ?: 'http://localhost/hamro');
define('SHOP_WHATSAPP_NUMBER', getenv('SHOP_WHATSAPP_NUMBER') ?: '9779855085088');
define('WHATSAPP_API_TOKEN', getenv('WHATSAPP_API_TOKEN') ?: 'secure_token_12345');

// 3. Error Reporting (Dev vs Prod)
define('APP_ENV', getenv('APP_ENV') ?: 'development');

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>

