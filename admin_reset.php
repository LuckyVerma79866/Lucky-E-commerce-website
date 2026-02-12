<?php
/**
 * Admin Login Debugger & Password Reset
 * Visit: http://localhost/E-commerce/admin_reset.php
 */

include dirname(__FILE__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'config.php';

$message = '';
$error = '';

// Handle password reset
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
    $new_password = 'admin123';
    $hashed = password_hash($new_password, PASSWORD_BCRYPT);
    
    $stmt = $conn->prepare('UPDATE admin_users SET password = ? WHERE username = ?');
    $stmt->bind_param('ss', $hashed, $username);
    $username = 'admin';
    
    if ($stmt->execute()) {
        $message = '✅ Password reset successfully! Now you can login with: admin / admin123';
    } else {
        $error = '❌ Failed to reset password: ' . $stmt->error;
    }
    $stmt->close();
}

// Check admin user
$admin_exists = false;
$admin_data = null;

$stmt = $conn->prepare('SELECT admin_id, username, email, password FROM admin_users WHERE username = ?');
$stmt->bind_param('s', $username);
$username = 'admin';
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $admin_exists = true;
    $admin_data = $result->fetch_assoc();
}
$stmt->close();

// Test password verification
$test_password = 'admin123';
$verify_result = false;
if ($admin_data) {
    $verify_result = password_verify($test_password, $admin_data['password']);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login Debugger</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0F172A;
            color: #E5E7EB;
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        h1 { color: #3B82F6; }
        .status-box {
            background: #1E293B;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #3B82F6;
        }
        .success { border-left-color: #10b981; color: #10b981; }
        .error { border-left-color: #ef4444; color: #ef4444; }
        .info { border-left-color: #3B82F6; }
        button {
            background: #3B82F6;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover { background: #2563EB; }
        pre {
            background: #0F172A;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
        }
        .link { color: #3B82F6; text-decoration: none; }
        .link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>🔧 Admin Login Debugger</h1>
    
    <?php if ($message): ?>
        <div class="status-box success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="status-box error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="status-box">
        <h2>Database Status</h2>
        <p>✅ Database connected successfully</p>
    </div>
    
    <div class="status-box info">
        <h2>Admin User Status</h2>
        <?php if ($admin_exists): ?>
            <p>✅ Admin user EXISTS in database</p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($admin_data['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($admin_data['email']); ?></p>
            <p><strong>Password Hash:</strong></p>
            <pre><?php echo htmlspecialchars($admin_data['password']); ?></pre>
        <?php else: ?>
            <p>❌ Admin user does NOT exist in database</p>
        <?php endif; ?>
    </div>
    
    <div class="status-box info">
        <h2>Password Verification Test</h2>
        <?php if ($admin_exists): ?>
            <p><strong>Testing password:</strong> admin123</p>
            <?php if ($verify_result): ?>
                <p>✅ Password verification: SUCCESS</p>
                <p>The password "admin123" matches the hash in the database.</p>
            <?php else: ?>
                <p>❌ Password verification: FAILED</p>
                <p>The password "admin123" does NOT match the hash in the database.</p>
                <p style="margin-top: 20px;">Try resetting the password below:</p>
            <?php endif; ?>
        <?php else: ?>
            <p>⚠️ Cannot test - admin user does not exist</p>
        <?php endif; ?>
    </div>
    
    <div class="status-box">
        <h2>🔑 Reset Admin Password</h2>
        <form method="POST" action="">
            <p>Click the button below to reset the admin password to: <strong>admin123</strong></p>
            <button type="submit" name="reset_password" value="1">Reset Password Now</button>
        </form>
    </div>
    
    <div class="status-box">
        <h2>Next Steps</h2>
        <ol>
            <li>Click "Reset Password Now" above</li>
            <li>Wait for the success message</li>
            <li>Go to <a href="admin/login.php" class="link">Admin Login</a></li>
            <li>Use: <strong>admin</strong> / <strong>admin123</strong></li>
        </ol>
    </div>
    
    <p style="margin-top: 40px; text-align: center;">
        <a href="index.php" class="link">← Back to Home</a>
    </p>
</body>
</html>
