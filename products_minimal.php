<?php
include 'includes/config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Minimal Products Test</title>
</head>
<body>
    <h1>Minimal Products Test</h1>
    <p>Testing if database queries cause refresh...</p>";

// Simple database test
$result = $conn->query('SELECT COUNT(*) as count FROM products');
if ($result) {
    $row = $result->fetch_assoc();
    echo "<p>Products in database: " . $row['count'] . "</p>";
} else {
    echo "<p>Database error: " . $conn->error . "</p>";
}

echo "<p>Session user_id: " . ($_SESSION['user_id'] ?? 'not set') . "</p>";

echo "<script>
// Debug: Track page loads
if (!window.pageLoadCount) window.pageLoadCount = 0;
window.pageLoadCount++;
console.log('Minimal products page loaded ' + window.pageLoadCount + ' times');
document.body.innerHTML += '<p>Load count: ' + window.pageLoadCount + '</p>';
</script>
</body>
</html>";
?>
