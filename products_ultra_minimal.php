<?php
include 'includes/config.php';

$result = $conn->query('SELECT COUNT(*) as count FROM products');
$row = $result->fetch_assoc();
$count = $row['count'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ultra Minimal</title>
</head>
<body>
    <h1>Ultra Minimal Products Test</h1>
    <p>Products count: <?php echo $count; ?></p>
    <p>Session user_id: <?php echo $_SESSION['user_id'] ?? 'none'; ?></p>
    <p>Time: <?php echo date('H:i:s'); ?></p>
</body>
</html>
