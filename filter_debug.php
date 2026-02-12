<?php
include 'includes/config.php';

echo "<h2>Debug: Filter Variables</h2>";
echo "Search: " . (isset($_GET['search']) ? htmlspecialchars($_GET['search']) : 'Not set') . "<br>";
echo "Category: " . (isset($_GET['category']) ? $_GET['category'] : 'Not set') . "<br>";
echo "Sort: " . (isset($_GET['sort']) ? htmlspecialchars($_GET['sort']) : 'Not set') . "<br>";

$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : 'latest';

echo "<h3>Processed Values:</h3>";
echo "Search: " . $search . "<br>";
echo "Category ID: " . $category_id . "<br>";
echo "Sort: " . $sort . "<br>";

// Build query
$query = 'SELECT * FROM products WHERE 1=1';
$params = [];
$types = '';

if (!empty($search)) {
    $search_term = '%' . $search . '%';
    $query .= ' AND (name LIKE ? OR description LIKE ?)';
    $params = [$search_term, $search_term];
    $types = 'ss';
    echo "<p>Search query added</p>";
}

if ($category_id > 0) {
    $query .= ' AND category_id = ?';
    $params[] = $category_id;
    $types .= 'i';
    echo "<p>Category filter added</p>";
}

// Add sorting
switch ($sort) {
    case 'price_low':
        $query .= ' ORDER BY price ASC';
        echo "<p>Sorted by price low to high</p>";
        break;
    case 'price_high':
        $query .= ' ORDER BY price DESC';
        echo "<p>Sorted by price high to low</p>";
        break;
    case 'name':
        $query .= ' ORDER BY name ASC';
        echo "<p>Sorted by name</p>";
        break;
    default:
        $query .= ' ORDER BY product_id DESC';
        echo "<p>Sorted by latest</p>";
}

echo "<h3>Final Query:</h3>";
echo htmlspecialchars($query) . "<br>";

echo "<h3>Query Params:</h3>";
echo "<pre>";
print_r($params);
echo "</pre>";

// Execute query
if (empty($params)) {
    $result = $conn->query($query);
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
} else {
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        $stmt->close();
    }
}

echo "<h3>Results:</h3>";
echo "Found " . count($products) . " products<br>";
if (!empty($products)) {
    echo "<ul>";
    foreach ($products as $p) {
        echo "<li>" . $p['name'] . " - ₹" . $p['price'] . "</li>";
    }
    echo "</ul>";
}
?>
