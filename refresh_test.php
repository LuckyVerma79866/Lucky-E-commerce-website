<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refresh Test - E-Commerce Store</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { background: #f5f5f5; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .counter { font-size: 24px; font-weight: bold; color: #2563eb; }
        .warning { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Page Refresh Test</h1>

    <div class="test-section">
        <h2>Page Load Counter</h2>
        <p>This counter will increment every time the page loads/refreshes:</p>
        <div class="counter" id="loadCounter">Loading...</div>
        <p><small>If this number keeps increasing without you refreshing manually, there's a refresh loop.</small></p>
    </div>

    <div class="test-section">
        <h2>Test Links</h2>
        <p>Click these links to test different product pages:</p>
        <ul>
            <li><a href="products.php">products.php</a></li>
            <li><a href="products_safe.php">products_safe.php</a></li>
            <li><a href="products_new.php">products_new.php</a></li>
        </ul>
    </div>

    <div class="test-section">
        <h2>Browser Console</h2>
        <p>Open your browser's developer tools (F12) and check the Console tab. Look for messages like:</p>
        <code>"Page loaded X times at HH:MM:SS"</code>
        <p class="warning">If you see the counter increasing rapidly, the page is refreshing automatically.</p>
    </div>

    <script>
    // Track page loads
    if (!window.pageLoadCount) {
        window.pageLoadCount = 0;
    }
    window.pageLoadCount++;
    console.log(`Page loaded ${window.pageLoadCount} times at ${new Date().toLocaleTimeString()}`);

    // Update counter display
    document.getElementById('loadCounter').textContent = window.pageLoadCount;

    // Warn if refreshing too fast
    if (window.pageLoadCount > 5) {
        alert('WARNING: Page is refreshing automatically! Check browser console and server logs.');
    }
    </script>
</body>
</html>
