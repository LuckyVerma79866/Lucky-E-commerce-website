<?php
include 'includes/config.php';

echo "<h1>Product Image URLs in Database</h1>";
$result = $conn->query('SELECT name, image_url FROM products');
while ($row = $result->fetch_assoc()) {
    echo "<p><strong>" . htmlspecialchars($row['name']) . ":</strong> " . htmlspecialchars($row['image_url']) . "</p>";
}

echo "<h1>Files in uploads directory</h1>";
$files = scandir('uploads');
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        echo "<p>" . htmlspecialchars($file) . "</p>";
    }
}
?>
