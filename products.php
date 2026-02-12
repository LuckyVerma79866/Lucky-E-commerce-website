<?php
include 'includes/config.php';

$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : 'latest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Get all categories
$categories = [];
$cat_result = $conn->query('SELECT category_id, category_name FROM categories ORDER BY category_name');
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row;
}

// Build query with search and filters
$query = 'SELECT * FROM products WHERE 1=1';
$count_query = 'SELECT COUNT(*) as total FROM products WHERE 1=1';
$params = [];
$types = '';

if (!empty($search)) {
    $search_term = '%' . $search . '%';
    $query .= ' AND (name LIKE ? OR description LIKE ?)';
    $count_query .= ' AND (name LIKE ? OR description LIKE ?)';
    $params = [$search_term, $search_term];
    $types = 'ss';
}

if ($category_id > 0) {
    $query .= ' AND category_id = ?';
    $count_query .= ' AND category_id = ?';
    $params[] = $category_id;
    $types .= 'i';
}

// Add sorting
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

$query .= ' LIMIT ? OFFSET ?';
$params[] = $per_page;
$params[] = $offset;
$types .= 'ii';

// Get total count
$count_stmt = $conn->prepare($count_query);
if (!empty($search) || $category_id > 0) {
    $count_params = array_slice($params, 0, count($params) - 2);
    $count_types = substr($types, 0, strlen($types) - 2);
    if (!empty($count_params)) {
        $count_stmt->bind_param($count_types, ...$count_params);
    }
}
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_count = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_count / $per_page);

// Get products
$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
$stmt->close();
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
                        <input type="text" id="search" name="search" value="<?php echo $search; ?>" placeholder="Search...">
                    </div>
                    
                    <div class="filter-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="0">All Categories</option>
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
            </aside>
            
            <main class="products-content">
                <h1>Our Products</h1>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($products)): ?>
                    <div class="no-products">
                        <p>No products found. Try adjusting your filters.</p>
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
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort; ?>&page=1">First</a>
                                <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $page - 1; ?>">Previous</a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $i; ?>" 
                                   class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $page + 1; ?>">Next</a>
                                <a href="?search=<?php echo urlencode($search); ?>&category=<?php echo $category_id; ?>&sort=<?php echo $sort; ?>&page=<?php echo $total_pages; ?>">Last</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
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
