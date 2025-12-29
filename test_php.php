<?php
// PHP Test Script
echo "<h1>PHP is Working!</h1>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Server Software:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";

// Test mail function availability
if (function_exists('mail')) {
    echo "<p style='color: green;'><strong>✓ mail() function is available</strong></p>";
} else {
    echo "<p style='color: red;'><strong>✗ mail() function is NOT available</strong></p>";
}

// Check for important PHP extensions
$extensions = ['curl', 'mbstring', 'openssl', 'json'];
echo "<h2>PHP Extensions:</h2><ul>";
foreach ($extensions as $ext) {
    $loaded = extension_loaded($ext);
    $status = $loaded ? '✓' : '✗';
    $color = $loaded ? 'green' : 'red';
    echo "<li style='color: $color;'>$status $ext</li>";
}
echo "</ul>";

// Display phpinfo (comment out in production)
echo "<hr>";
echo "<h2>Full PHP Info:</h2>";
phpinfo();
?>