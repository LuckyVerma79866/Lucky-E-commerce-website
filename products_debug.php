<?php
include 'includes/config.php';

// Simple version without complex queries
$products = [];
$result = $conn->query('SELECT * FROM products ORDER BY product_id DESC LIMIT 12');
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// Get categories simply
$categories = [];
$cat_result = $conn->query('SELECT category_id, category_name FROM categories ORDER BY category_name');
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Debug - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="products-page">
            <aside class="sidebar">
                <h3>Filters (Disabled for Debug)</h3>
                <p>Simple debug version</p>
            </aside>

            <main class="products-content">
                <h1>Products Debug</h1>

                <?php if (empty($products)): ?>
                    <div class="no-products">
                        <p>No products found.</p>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="uploads/<?php echo htmlspecialchars($product['image_url']); ?>"
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         onerror="this.src='uploads/product.jpg'">
                                </div>
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <div class="product-footer">
                                    <span class="price"><?php echo format_price($product['price']); ?></span>
                                    <?php if (is_user_logged_in()): ?>
                                        <form method="POST" action="cart_actions.php" style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                            <input type="hidden" name="action" value="add">
                                            <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
                                        </form>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-sm btn-primary">Login to Buy</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
    // Debug: Track page loads
    if (!window.pageLoadCount) {
        window.pageLoadCount = 0;
    }
    window.pageLoadCount++;
    console.log(`Debug page loaded ${window.pageLoadCount} times at ${new Date().toLocaleTimeString()}`);
    document.body.innerHTML += '<div style="position:fixed;bottom:10px;right:10px;background:red;color:white;padding:5px;border-radius:5px;">Load: ' + window.pageLoadCount + '</div>';
    </script>
</body>
</html>
