<?php
include 'includes/config.php';

// Get featured products
$featured_products = [];
$result = $conn->query('
    SELECT product_id, name, price, image_url
    FROM products
    ORDER BY product_id DESC
    LIMIT 6
');
while ($row = $result->fetch_assoc()) {
    $featured_products[] = $row;
}

// Get categories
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
    <title><?php echo SITE_NAME; ?> - Professional E-Commerce Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <!-- Hero Section -->
        <section class="hero" style="background: linear-gradient(135deg, #1f2937 0%, #374151 100%); color: white; padding: 80px 20px; text-align: center;">
            <div class="container">
                <h1 style="font-size: 48px; margin-bottom: 20px;">Welcome to <?php echo SITE_NAME; ?></h1>
                <p style="font-size: 20px; margin-bottom: 30px; color: #d1d5db;">Discover quality products at unbeatable prices</p>
                <a href="products.php" class="btn btn-primary" style="font-size: 16px; padding: 15px 30px;">Shop Now</a>
            </div>
        </section>
        
        <!-- Categories Section -->
        <section style="padding: 60px 20px; background-color: white;">
            <div class="container">
                <h2 style="text-align: center; margin-bottom: 40px; color: #1f2937; font-size: 32px;">Shop by Category</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <?php foreach ($categories as $category): ?>
                        <a href="products.php?category=<?php echo $category['category_id']; ?>" style="text-decoration: none;">
                            <div style="background-color: #f3f4f6; padding: 30px; border-radius: 8px; text-align: center; cursor: pointer; transition: all 0.3s; border: 2px solid transparent;">
                                <h3 style="color: #1f2937; margin: 0; font-size: 18px;"><?php echo htmlspecialchars($category['category_name']); ?></h3>
                                <p style="color: #6b7280; margin: 10px 0 0 0;">Explore →</p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        
        <!-- Featured Products -->
        <section style="padding: 60px 20px; background-color: #f9fafb;">
            <div class="container">
                <h2 style="text-align: center; margin-bottom: 40px; color: #1f2937; font-size: 32px;">Featured Products</h2>
                <div class="products-grid">
                    <?php foreach ($featured_products as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="uploads/<?php echo htmlspecialchars($product['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-footer">
                                <span class="price"><?php echo format_price($product['price']); ?></span>
                                <?php if (is_user_logged_in()): ?>
                                    <form method="POST" action="cart_actions.php" class="add-to-cart-form">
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
            </div>
        </section>
        
        <!-- Features Section -->
        <section style="padding: 60px 20px; background-color: white;">
            <div class="container">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; text-align: center;">
                    <div>
                        <h3 style="color: #2563eb; margin-bottom: 15px; font-size: 24px;">🚚 Fast Shipping</h3>
                        <p style="color: #6b7280;">Quick and reliable delivery to your doorstep</p>
                    </div>
                    <div>
                        <h3 style="color: #2563eb; margin-bottom: 15px; font-size: 24px;">🔒 Secure Checkout</h3>
                        <p style="color: #6b7280;">Your payment information is safe and secure</p>
                    </div>
                    <div>
                        <h3 style="color: #2563eb; margin-bottom: 15px; font-size: 24px;">💳 Easy Returns</h3>
                        <p style="color: #6b7280;">Hassle-free returns within 30 days</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
