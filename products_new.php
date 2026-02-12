<?php
include 'includes/config.php';

// Check current filter values
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : 'latest';

// Debug info
$debug_mode = true;

// Get all categories
$categories = [];
$cat_result = $conn->query('SELECT category_id, category_name FROM categories ORDER BY category_name');
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row;
}

// Build query
$query = 'SELECT * FROM products WHERE 1=1';
$params = [];
$types = '';

if (!empty($search)) {
    $search_term = '%' . $search . '%';
    $query .= ' AND (name LIKE ? OR description LIKE ?)';
    $params = [$search_term, $search_term];
    $types = 'ss';
}

if ($category_id > 0) {
    $query .= ' AND category_id = ?';
    $params[] = $category_id;
    $types .= 'i';
}

switch ($sort) {
    case 'price_low':
        $query .= ' ORDER BY price ASC';
        break;
    case 'price_high':
        $query .= ' ORDER BY price DESC';
        break;
    case 'name':
        $query .= ' ORDER BY name ASC';
        break;
    default:
        $query .= ' ORDER BY product_id DESC';
}

// Get products
$products = [];
if (empty($params)) {
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="products-page">
            <aside class="sidebar">
                <h3>Filters</h3>
                
                <form method="GET" class="filters-form">
                    <div class="filter-group">
                        <label for="search">Search Products</label>
                        <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search...">
                    </div>
                    
                    <div class="filter-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="0" <?php echo ($category_id == 0) ? 'selected' : ''; ?>>All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['category_id']; ?>" 
                                    <?php echo ($category_id == $cat['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="sort">Sort By</label>
                        <select id="sort" name="sort">
                            <option value="latest" <?php echo ($sort == 'latest') ? 'selected' : ''; ?>>Latest</option>
                            <option value="name" <?php echo ($sort == 'name') ? 'selected' : ''; ?>>Name (A-Z)</option>
                            <option value="price_low" <?php echo ($sort == 'price_low') ? 'selected' : ''; ?>>Price (Low to High)</option>
                            <option value="price_high" <?php echo ($sort == 'price_high') ? 'selected' : ''; ?>>Price (High to Low)</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Apply Filters</button>
                </form>
                
                <?php if ($debug_mode): ?>
                    <div style="margin-top: 20px; padding: 10px; background: #0F172A; border: 1px solid #334155; border-radius: 4px; font-size: 12px;">
                        <strong>Debug Info:</strong><br>
                        Search: <?php echo $search ?: '(empty)'; ?><br>
                        Category: <?php echo $category_id ?: 'All'; ?><br>
                        Sort: <?php echo $sort; ?><br>
                        Products: <?php echo count($products); ?>
                    </div>
                <?php endif; ?>
            </aside>
            
            <main class="products-content">
                <h1>Our Products</h1>
                
                <?php if (count($products) === 0): ?>
                    <div class="no-products">
                        <p>No products found matching your filters. Try adjusting your search criteria.</p>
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
                                <div class="product-description">
                                    <?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...
                                </div>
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
    console.log(`Page loaded ${window.pageLoadCount} times at ${new Date().toLocaleTimeString()}`);
    </script>
</body>
</html>
