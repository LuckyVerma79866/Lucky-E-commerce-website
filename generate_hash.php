<?php
/**
 * Password Hash Generator
 * This file generates bcrypt hashes for passwords
 * Visit: http://localhost/E-commerce/generate_hash.php
 */

$password = 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT);

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head><title>Password Hash Generator</title></head>";
echo "<body style='font-family: Arial; padding: 20px; background: #0F172A; color: #E5E7EB;'>";
echo "<h1>Password Hash Generator</h1>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<p><strong>Bcrypt Hash:</strong></p>";
echo "<textarea style='width: 100%; height: 100px; padding: 10px; background: #1E293B; color: #E5E7EB; border: 1px solid #3B82F6;' readonly>";
echo $hash;
echo "</textarea>";
echo "<h3>Instructions:</h3>";
echo "<ol>";
echo "<li>Copy the hash above</li>";
echo "<li>Go to phpMyAdmin: http://localhost/phpmyadmin</li>";
echo "<li>Click on <strong>ecommerce_db</strong></li>";
echo "<li>Click the <strong>SQL</strong> tab</li>";
echo "<li>Run this query (replace HASH_HERE with the copied hash):<br><br>";
echo "<code style='background: #1E293B; padding: 10px; display: block; border: 1px solid #3B82F6;'>";
echo "UPDATE admin_users SET password = 'HASH_HERE' WHERE username = 'admin';";
echo "</code></li>";
echo "<li>Then try logging in with:<br>";
echo "  - Username: <strong>admin</strong><br>";
echo "  - Password: <strong>admin123</strong>";
echo "</li>";
echo "</ol>";
echo "<p><a href='admin/login.php' style='color: #3B82F6;'>Go to Admin Login</a></p>";
echo "</body>";
echo "</html>";
?>
