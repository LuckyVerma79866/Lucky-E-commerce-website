<?php
include 'includes/config.php';

// Get all products
$result = $conn->query('SELECT product_id, name, image_url FROM products');
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// Get available image files
$files = scandir('uploads');
$image_files = array_filter($files, function($f) {
    return $f != '.' && $f != '..' && !is_dir('uploads/'.$f) && preg_match('/\.(jpg|jpeg|png|gif)$/i', $f);
});

// Use the first available image as default
$default_image = !empty($image_files) ? reset($image_files) : 'product.jpg';

echo "<h1>Fixing Product Image URLs</h1>";
echo "<p>Using default image: <strong>$default_image</strong></p>";

foreach ($products as $product) {
    // Check if current image exists
    $current_image = $product['image_url'];
    $image_path = 'uploads/' . $current_image;

    if (!file_exists($image_path) || empty($current_image)) {
        // Update to default image
        $stmt = $conn->prepare('UPDATE products SET image_url = ? WHERE product_id = ?');
        $stmt->bind_param('si', $default_image, $product['product_id']);
        $stmt->execute();
        $stmt->close();

        echo "<p>Updated: {$product['name']} -> $default_image</p>";
    } else {
        echo "<p>OK: {$product['name']} -> $current_image</p>";
    }
}

echo "<h2>All products updated successfully!</h2>";
?>
