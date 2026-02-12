<?php
include 'includes/config.php';
require_login();

$user_id = get_user_id();

// Get cart items for checkout
$stmt = $conn->prepare('
    SELECT c.product_id, c.quantity, p.name, p.price
    FROM cart c
    JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id = ?
');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 10; // Shipping cost

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['price'] * $row['quantity'];
}
$stmt->close();

if (empty($cart_items)) {
    header('Location: cart.php');
    exit();
}

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'place_order') {
    // Create order
    $order_stmt = $conn->prepare('INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, "pending")');
    $order_stmt->bind_param('id', $user_id, $total_price);
    $order_stmt->execute();
    $order_id = $order_stmt->insert_id;
    $order_stmt->close();
    
    // Add order items
    foreach ($cart_items as $item) {
        $item_stmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
        $item_stmt->bind_param('iiii', $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $item_stmt->execute();
        
        // Update product stock
        $stock_stmt = $conn->prepare('UPDATE products SET stock = stock - ? WHERE product_id = ?');
        $stock_stmt->bind_param('ii', $item['quantity'], $item['product_id']);
        $stock_stmt->execute();
        $stock_stmt->close();
        
        $item_stmt->close();
    }
    
    // Clear cart
    $clear_stmt = $conn->prepare('DELETE FROM cart WHERE user_id = ?');
    $clear_stmt->bind_param('i', $user_id);
    $clear_stmt->execute();
    $clear_stmt->close();
    
    $_SESSION['success'] = 'Order placed successfully! Order ID: ' . $order_id;
    header('Location: orders.php');
    exit();
}

// Get user information
$user_stmt = $conn->prepare('SELECT name, email, phone, address FROM users WHERE user_id = ?');
$user_stmt->bind_param('i', $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_info = $user_result->fetch_assoc();
$user_stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Checkout</h1>
        
        <div class="checkout-content">
            <div class="checkout-form">
                <h2>Shipping Information</h2>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" value="<?php echo htmlspecialchars($user_info['name']); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user_info['email']); ?>" readonly>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" value="<?php echo htmlspecialchars($user_info['phone'] ?? ''); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea readonly><?php echo htmlspecialchars($user_info['address'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <h2>Order Summary</h2>
                    <table class="checkout-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo format_price($item['price']); ?></td>
                                    <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="shipping-row">
                                <td colspan="3">Shipping</td>
                                <td><?php echo format_price(10); ?></td>
                            </tr>
                            <tr class="total-row">
                                <td colspan="3"><strong>Total</strong></td>
                                <td><strong><?php echo format_price($total_price); ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="checkout-actions">
                        <input type="hidden" name="action" value="place_order">
                        <button type="submit" class="btn btn-primary">Place Order</button>
                        <a href="cart.php" class="btn btn-secondary">Continue Shopping</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
