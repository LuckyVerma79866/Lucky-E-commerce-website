<?php
// Simple test page with no includes or complex logic
echo "<!DOCTYPE html>
<html>
<head>
    <title>Simple Test</title>
</head>
<body>
    <h1>Simple Test Page</h1>
    <p>Time: " . date('H:i:s') . "</p>
    <p>Request URI: " . $_SERVER['REQUEST_URI'] . "</p>
    <p>If this page refreshes automatically, the issue is server/browser related.</p>

    <script>
    // Track loads
    if (!window.simpleLoadCount) window.simpleLoadCount = 0;
    window.simpleLoadCount++;
    console.log('Simple page loaded ' + window.simpleLoadCount + ' times');

    document.body.innerHTML += '<p>Load count: ' + window.simpleLoadCount + '</p>';
    </script>
</body>
</html>";
?>
