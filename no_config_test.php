<?php
// Test without config.php - just basic PHP
echo "<!DOCTYPE html>
<html>
<head>
    <title>No Config Test</title>
</head>
<body>
    <h1>No Config Test</h1>
    <p>This page doesn't include config.php</p>
    <p>Time: " . date('H:i:s') . "</p>
    <p>Request URI: " . $_SERVER['REQUEST_URI'] . "</p>

    <script>
    if (!window.pageLoadCount) window.pageLoadCount = 0;
    window.pageLoadCount++;
    console.log('No config page loaded ' + window.pageLoadCount + ' times');
    document.body.innerHTML += '<p>Load count: ' + window.pageLoadCount + '</p>';
    </script>
</body>
</html>";
?>
