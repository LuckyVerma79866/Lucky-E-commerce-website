<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP is working!<br>";

// Test database connection
$conn = new mysqli('localhost', 'root', '', 'ecommerce_db');

if ($conn->connect_error) {
    echo "Database connection failed: " . $conn->connect_error;
} else {
    echo "Database connected successfully!<br>";
    
    // Test query
    $result = $conn->query('SELECT COUNT(*) as count FROM products');
    if ($result) {
        $row = $result->fetch_assoc();
        echo "Products count: " . $row['count'] . "<br>";
    } else {
        echo "Query failed: " . $conn->error;
    }
}
?>
