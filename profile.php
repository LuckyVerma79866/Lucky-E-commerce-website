<?php
include 'includes/config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'update' && is_user_logged_in()) {
        $user_id = get_user_id();
        $name = sanitize_input($_POST['name']);
        $phone = sanitize_input($_POST['phone']);
        $address = sanitize_input($_POST['address']);
        
        if (!empty($name)) {
            $stmt = $conn->prepare('UPDATE users SET name = ?, phone = ?, address = ? WHERE user_id = ?');
            $stmt->bind_param('sssi', $name, $phone, $address, $user_id);
            if ($stmt->execute()) {
                $_SESSION['user_name'] = $name;
                $_SESSION['success'] = 'Profile updated successfully!';
            }
            $stmt->close();
        }
    }
}

// Get user data if logged in
$user_data = null;
if (is_user_logged_in()) {
    $user_id = get_user_id();
    $stmt = $conn->prepare('SELECT name, email, phone, address FROM users WHERE user_id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    $stmt->close();
} else {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="profile-container">
            <h1>My Profile</h1>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="profile-form">
                <input type="hidden" name="action" value="update">
                
                <div class="form-group">
                    <label>Email Address (Cannot be changed)</label>
                    <input type="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" disabled>
                </div>
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user_data['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address"><?php echo htmlspecialchars($user_data['address'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
            
            <hr>
            
            <div class="profile-links">
                <a href="orders.php" class="btn btn-secondary">View Orders</a>
                <a href="cart.php" class="btn btn-secondary">View Cart</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
