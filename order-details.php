<?php
include 'includes/config.php';
require_login();

$user_id = get_user_id();
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Get order details
$stmt = $conn->prepare('
    SELECT o.order_id, o.total_amount, o.status, o.created_at
    FROM orders o
    WHERE o.order_id = ? AND o.user_id = ?
');
$stmt->bind_param('ii', $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('Location: orders.php');
    exit();
}

$order = $result->fetch_assoc();
$stmt->close();

// Get order items
$items_stmt = $conn->prepare('
    SELECT oi.product_id, oi.quantity, oi.price, p.name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = ?
');
$items_stmt->bind_param('i', $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();

$items = [];
while ($row = $items_result->fetch_assoc()) {
    $items[] = $row;
}
$items_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Order Details</h1>
        
        <div class="order-details">
            <div class="order-header">
                <h2>Order #<?php echo $order['order_id']; ?></h2>
                <p>Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
            </div>
            
            <div class="order-status">
                <span class="status-badge status-<?php echo $order['status']; ?>">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </div>
            
            <table class="details-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo format_price($item['price']); ?></td>
                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="order-total">
                <h3>Total Amount: <?php echo format_price($order['total_amount']); ?></h3>
            </div>
            
            <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
