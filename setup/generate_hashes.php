<?php
/**
 * Generate Password Hashes
 * Run this file to generate correct password hashes for the sample data
 */

echo "Generating password hashes...\n\n";

// Generate hash for "admin123"
$admin_hash = password_hash("admin123", PASSWORD_DEFAULT);
echo "Password: admin123\n";
echo "Hash: $admin_hash\n\n";

// Generate hash for "user123"
$user_hash = password_hash("user123", PASSWORD_DEFAULT);
echo "Password: user123\n";
echo "Hash: $user_hash\n\n";

// Output SQL statements
echo "=== SQL Statements ===\n\n";

// Admin
echo "-- Admin user (password: admin123)\n";
echo "UPDATE users SET password = '$admin_hash' WHERE email = 'admin@hamro.com';\n\n";

// Users
echo "-- Regular users (password: user123)\n";
echo "UPDATE users SET password = '$user_hash' WHERE email IN ('ram@email.com', 'sita@email.com', 'hari@email.com', 'gita@email.com', 'bibek@email.com');\n";
