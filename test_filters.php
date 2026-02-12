<?php
echo "<h1>Simple Filter Test</h1>";
echo "<h2>Step 1: Check GET Parameters</h2>";
echo "All GET params: ";
echo "<pre>";
var_dump($_GET);
echo "</pre>";

echo "<h2>Step 2: Test Form Submission</h2>";
?>

<form method="GET" action="" style="background: #1E293B; padding: 20px; border-radius: 8px; color: #E5E7EB;">
    <p>
        <label>Category:</label><br>
        <select name="category">
            <option value="0">All</option>
            <option value="1">Electronics</option>
            <option value="2">Clothing</option>
            <option value="3">Books</option>
            <option value="4">Home & Kitchen</option>
            <option value="5">Sports</option>
        </select>
    </p>
    
    <p>
        <label>Sort:</label><br>
        <select name="sort">
            <option value="latest">Latest</option>
            <option value="price_low">Price Low to High</option>
            <option value="price_high">Price High to Low</option>
        </select>
    </p>
    
    <button type="submit" style="background: #3B82F6; color: white; padding: 10px 20px; border: none; cursor: pointer;">
        Click Me to Test
    </button>
</form>

<?php
echo "<h2>Step 3: If you selected something above and clicked the button:</h2>";
if (!empty($_GET)) {
    echo "Category selected: " . (isset($_GET['category']) ? $_GET['category'] : 'None') . "<br>";
    echo "Sort selected: " . (isset($_GET['sort']) ? $_GET['sort'] : 'None') . "<br>";
    
    // Now test the actual filter
    include 'includes/config.php';
    
    $category = (int)$_GET['category'] ?? 0;
    
    if ($category > 0) {
        $result = $conn->query("SELECT name, price FROM products WHERE category_id = $category");
        $count = $result->num_rows;
        echo "<p style='color: #10b981;'>✅ Found $count products in this category</p>";
        
        if ($count > 0) {
            echo "<ul>";
            while ($row = $result->fetch_assoc()) {
                echo "<li>" . $row['name'] . " - ₹" . $row['price'] . "</li>";
            }
            echo "</ul>";
        }
    } else {
        $result = $conn->query("SELECT COUNT(*) as count FROM products");
        $row = $result->fetch_assoc();
        echo "<p style='color: #10b981;'>✅ Showing all " . $row['count'] . " products</p>";
    }
} else {
    echo "<p style='color: #9CA3AF;'>Select an option and click the button above...</p>";
}
?>
