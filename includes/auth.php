<?php
/**
 * includes/auth.php - Authentication and Session Management
 * Hamro Pustak Pasal - Stationery Shop
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400, // 24 hours
        'cookie_httponly' => true,
        'use_strict_mode' => true
    ]);
}

// Database configuration is now in db.php
require_once __DIR__ . '/db.php';

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if current user is admin
 */
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Require user to be logged in - redirect to login if not
 */
function require_login($redirect = '/hm/login.php') {
    if (!is_logged_in()) {
        header("Location: $redirect");
        exit;
    }
}

/**
 * Require admin access - redirect to products if not admin
 */
function require_admin() {
    require_login('/hm/login.php');
    if (!is_admin()) {
        header("Location: /hm/index.php");
        exit;
    }
}

/**
 * Get current logged in user ID
 */
function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current logged in user name
 */
function get_current_user_name() {
    return $_SESSION['user_name'] ?? 'Guest';
}

/**
 * Get current user email
 */
function get_current_user_email() {
    return $_SESSION['user_email'] ?? '';
}

/**
 * Get current user role
 */
function get_current_user_role() {
    return $_SESSION['user_role'] ?? 'user';
}

/**
 * Get current user profile image
 */
function get_current_user_image() {
    if (isset($_SESSION['user_image']) && !empty($_SESSION['user_image'])) {
        return $_SESSION['user_image'];
    }
    return null;
}

/**
 * Log in a user
 * @param array $user User data from database
 */
function login_user($user) {
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_image'] = $user['profile_image'] ?? null;
    $_SESSION['logged_in_at'] = time();
}

/**
 * Log out current user
 */
function logout_user() {
    // Clear all session variables
    $_SESSION = [];
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to homepage
    header("Location: /index.php");
    exit;
}

/**
 * Check if user's session has expired (30 minutes of inactivity)
 */
function session_expired() {
    if (!isset($_SESSION['logged_in_at'])) {
        return true;
    }
    
    $inactive = 30 * 60; // 30 minutes in seconds
    $session_life = time() - $_SESSION['logged_in_at'];
    
    if ($session_life > $inactive) {
        logout_user();
        return true;
    }
    
    // Update last activity time
    $_SESSION['logged_in_at'] = time();
    return false;
}

/**
 * Get user by ID
 */
function get_user_by_id($conn, $user_id) {
    $user_id = (int)$user_id;
    $result = $conn->query("SELECT * FROM users WHERE id = $user_id");
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Get user by email
 */
function get_user_by_email($conn, $email) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/*************  ✨ Windsurf Command 🌟  *************/
/**
 * Register a new user
 */
function register_user($conn, $name, $email, $phone, $password) {
    // Sanitize inputs
    $name = sanitize($conn, $name);
    $email = sanitize($conn, $email);
    $phone = sanitize($conn, $phone);
    
    // Check if email already exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        return ['success' => false, 'message' => 'Email already registered'];
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, phone_number, password, role) VALUES (?, ?, ?, ?, ?, 'user')");
    $stmt->bind_param("sssss", $name, $email, $phone, $phone, $hashed_password);
    
    if ($stmt->execute()) {
        $user_id = $conn->insert_id;
        
        // Auto-login
        $user = [
            'id' => $user_id,
            'name' => $name,
            'email' => $email,
            'role' => 'user'
        ];
        login_user($user);
        
        return ['success' => true, 'user_id' => $user_id];
    }
    
    return ['success' => false, 'message' => 'Registration failed. Please try again.'];
}
/*******  427b3a43-0c1b-4757-ac51-9405ed37b67e  *******/

/**
 * Update user profile
 */
function update_user_profile($conn, $user_id, $data) {
    $user_id = (int)$user_id;
    $name = sanitize($conn, $data['name']);
    $phone = sanitize($conn, $data['phone']);
    $address = sanitize($conn, $data['address'] ?? '');
    
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, phone_number = ?, address = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $phone, $phone, $address, $user_id);
    
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $name;
        return ['success' => true];
    }
    
    return ['success' => false, 'message' => 'Update failed'];
}

/**
 * Change user password
 */
function change_password($conn, $user_id, $current_password, $new_password) {
    $user_id = (int)$user_id;
    
    // Get current user
    $user = get_user_by_id($conn, $user_id);
    if (!$user) {
        return ['success' => false, 'message' => 'User not found'];
    }
    
    // Verify current password
    if (!password_verify($current_password, $user['password'])) {
        return ['success' => false, 'message' => 'Current password is incorrect'];
    }
    
    // Validate new password
    if (strlen($new_password) < 6) {
        return ['success' => false, 'message' => 'New password must be at least 6 characters'];
    }
    
    // Update password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashed_password, $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true];
    }
    
    return ['success' => false, 'message' => 'Password change failed'];
}

/**
 * CSRF Token generation and validation
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

/**
 * Remember me functionality - set remember token
 */
function set_remember_token($conn, $user_id) {
    $token = bin2hex(random_bytes(64));
    $expires = date('Y-m-d H:i:s', strtotime('+30 days'));
    $user_id = (int)$user_id;
    
    // Store token (you may want to create a remember_tokens table)
    // For simplicity, we'll use a cookie approach
    
    $cookie_data = json_encode([
        'token' => $token,
        'expires' => $expires
    ]);
    
    setcookie('remember_me', $cookie_data, time() + (30 * 24 * 60 * 60), '/', '', false, true);
}

/**
 * Validate remember token on login
 */
function validate_remember_token($conn) {
    if (!isset($_COOKIE['remember_me'])) {
        return null;
    }
    
    try {
        $data = json_decode($_COOKIE['remember_me'], true);
        if (!$data || strtotime($data['expires']) < time()) {
            setcookie('remember_me', '', time() - 3600, '/');
            return null;
        }
        
        // In production, validate against database token
        // For now, return the user ID from session if exists
        
    } catch (Exception $e) {
        return null;
    }
    
    return null;
}
