<?php
/**
 * Fix Password Hashes
 * Run this file to fix the password hashes in the database
 * Access via: http://localhost/hamro/fix_passwords.php
 */

require_once 'includes/db.php';

echo "<h2>Fixing Password Hashes...</h2>";

try {
    // Generate correct hashes
    $admin_hash = password_hash("admin123", PASSWORD_DEFAULT);
    $user_hash = password_hash("user123", PASSWORD_DEFAULT);
    
    echo "<p>Generated admin hash: " . substr($admin_hash, 0, 30) . "...</p>";
    echo "<p>Generated user hash: " . substr($user_hash, 0, 30) . "...</p>";
    
    // Update admin
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = 'admin@hamro.com'");
    $stmt->bind_param("s", $admin_hash);
    $stmt->execute();
    echo "<p style='color: green;'>✓ Admin password updated</p>";
    
    // Update users
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email IN ('ram@email.com', 'sita@email.com', 'hari@email.com', 'gita@email.com', 'bibek@email.com')");
    $stmt->bind_param("s", $user_hash);
    $stmt->execute();
    echo "<p style='color: green;'>✓ User passwords updated</p>";
    
    // Show current users
    echo "<h3>Current Users:</h3>";
    $result = $conn->query("SELECT id, name, email, role FROM users");
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . $row['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Test Credentials:</h3>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> admin@hamro.com / admin123</li>";
    echo "<li><strong>User:</strong> ram@email.com / user123</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
