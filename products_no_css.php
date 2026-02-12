<?php
include 'includes/config.php';

// Simple version without CSS
$products = [];
$result = $conn->query('SELECT * FROM products ORDER BY product_id DESC LIMIT 12');
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products No CSS - <?php echo SITE_NAME; ?></title>
    <!-- No CSS included -->
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <h1>Products (No CSS)</h1>

        <?php if (empty($products)): ?>
            <p>No products found.</p>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                <?php foreach ($products as $product): ?>
                    <div style="border: 1px solid #ddd; padding: 15px; border-radius: 5px;">
                        <img src="uploads/<?php echo htmlspecialchars($product['image_url']); ?>"
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             style="width: 100%; height: 200px; object-fit: cover;"
                             onerror="this.src='uploads/product.jpg'">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                        <p style="font-weight: bold; color: green;"><?php echo format_price($product['price']); ?></p>
                        <?php if (is_user_logged_in()): ?>
                            <form method="POST" action="cart_actions.php" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" style="background: blue; color: white; padding: 5px 10px; border: none; cursor: pointer;">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <a href="login.php" style="background: blue; color: white; padding: 5px 10px; text-decoration: none; display: inline-block;">Login to Buy</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
    // Debug: Track page loads
    if (!window.pageLoadCount) {
        window.pageLoadCount = 0;
    }
    window.pageLoadCount++;
    console.log(`No CSS page loaded ${window.pageLoadCount} times at ${new Date().toLocaleTimeString()}`);
    document.body.innerHTML += '<div style="position:fixed;bottom:10px;right:10px;background:red;color:white;padding:5px;border-radius:5px;">Load: ' + window.pageLoadCount + '</div>';
    </script>
</body>
</html>
