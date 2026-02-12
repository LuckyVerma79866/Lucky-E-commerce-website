<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "1. Starting index.php<br>";

include 'includes/config.php';
echo "2. Config included<br>";

// Get featured products
$featured_products = [];
echo "3. About to query products<br>";

$result = $conn->query('
    SELECT product_id, name, price, image_url
    FROM products
    ORDER BY product_id DESC
    LIMIT 6
');

if (!$result) {
    echo "ERROR: Query failed: " . $conn->error . "<br>";
} else {
    echo "4. Query succeeded<br>";
    while ($row = $result->fetch_assoc()) {
        $featured_products[] = $row;
    }
    echo "5. Products fetched: " . count($featured_products) . "<br>";
}

// Get categories
$categories = [];
$cat_result = $conn->query('SELECT category_id, category_name FROM categories ORDER BY category_name');
if (!$cat_result) {
    echo "ERROR: Categories query failed: " . $conn->error . "<br>";
} else {
    echo "6. Categories query succeeded<br>";
    while ($row = $cat_result->fetch_assoc()) {
        $categories[] = $row;
    }
    echo "7. Categories fetched: " . count($categories) . "<br>";
}

echo "8. About to output HTML<br>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Test</title>
</head>
<body>
    <h1>Debug Info</h1>
    <p>Products: <?php echo count($featured_products); ?></p>
    <p>Categories: <?php echo count($categories); ?></p>
</body>
</html>
