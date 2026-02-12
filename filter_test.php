<?php
include 'includes/config.php';

$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : 'latest';

// Get categories
$categories = [];
$cat_result = $conn->query('SELECT category_id, category_name FROM categories ORDER BY category_name');
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row;
}

// Build query with filters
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
<html>
<head>
    <title>Filter Test</title>
    <style>
        body { font-family: Arial; background: #0F172A; color: #E5E7EB; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 250px 1fr; gap: 20px; }
        .sidebar { background: #1E293B; padding: 20px; border-radius: 8px; height: fit-content; }
        .sidebar h3 { color: #3B82F6; margin-top: 0; }
        .filter-group { margin-bottom: 15px; }
        .filter-group label { display: block; margin-bottom: 5px; color: #E5E7EB; font-weight: bold; }
        .filter-group input,
        .filter-group select { width: 100%; padding: 8px; background: #0F172A; color: #E5E7EB; border: 1px solid #334155; border-radius: 4px; }
        button { background: #3B82F6; color: white; border: none; padding: 10px 20px; width: 100%; cursor: pointer; border-radius: 4px; font-weight: bold; }
        button:hover { background: #2563EB; }
        .products { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .product { background: #1E293B; padding: 15px; border-radius: 8px; text-align: center; }
        .product h4 { margin: 10px 0; color: #3B82F6; }
        .product p { color: #9CA3AF; margin: 5px 0; }
        .price { font-weight: bold; color: #10b981; font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h3>🔍 Filters</h3>
            <form method="GET" class="filters-form">
                <div class="filter-group">
                    <label for="search">🔎 Search</label>
                    <input type="text" id="search" name="search" value="<?php echo $search; ?>" placeholder="Product name...">
                </div>
                
                <div class="filter-group">
                    <label for="category">📂 Category</label>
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
                    <label for="sort">⬍ Sort By</label>
                    <select id="sort" name="sort">
                        <option value="latest" <?php echo ($sort == 'latest') ? 'selected' : ''; ?>>Latest</option>
                        <option value="name" <?php echo ($sort == 'name') ? 'selected' : ''; ?>>Name (A-Z)</option>
                        <option value="price_low" <?php echo ($sort == 'price_low') ? 'selected' : ''; ?>>Price (Low → High)</option>
                        <option value="price_high" <?php echo ($sort == 'price_high') ? 'selected' : ''; ?>>Price (High → Low)</option>
                    </select>
                </div>
                
                <button type="submit">Apply Filters</button>
            </form>
        </aside>
        
        <main>
            <h1>Products</h1>
            <p>
                <?php if (!empty($search)) echo "Search: <strong>" . htmlspecialchars($search) . "</strong> | "; ?>
                <?php if ($category_id > 0) echo "Category: <strong>" . htmlspecialchars($categories[array_search($category_id, array_column($categories, 'category_id'))]['category_name'] ?? '') . "</strong> | "; ?>
                Sort: <strong><?php echo ucfirst(str_replace('_', ' ', $sort)); ?></strong>
            </p>
            
            <?php if (empty($products)): ?>
                <p style="color: #ef4444;">❌ No products found. Try adjusting your filters.</p>
            <?php else: ?>
                <p>✅ Found <?php echo count($products); ?> product(s)</p>
                <div class="products">
                    <?php foreach ($products as $product): ?>
                        <div class="product">
                            <img src="uploads/<?php echo htmlspecialchars($product['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 style="width: 100%; height: 150px; object-fit: cover; border-radius: 4px;">
                            <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                            <p class="price">₹<?php echo number_format($product['price'], 2); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
