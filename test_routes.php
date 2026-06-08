<?php
// Simple diagnostic script
echo "<h1>Laravel Route Test</h1>";

// Check if we're in the right place
if (file_exists(__DIR__ . '/public/index.php')) {
    echo "<p style='color:green'>✓ public/index.php exists</p>";
} else {
    echo "<p style='color:red'>✗ public/index.php NOT found</p>";
}

// Check .htaccess
if (file_exists(__DIR__ . '/.htaccess')) {
    echo "<p style='color:green'>✓ Root .htaccess exists</p>";
    echo "<pre>" . htmlspecialchars(file_get_contents(__DIR__ . '/.htaccess')) . "</pre>";
} else {
    echo "<p style='color:red'>✗ Root .htaccess NOT found</p>";
}

// Check public .htaccess
if (file_exists(__DIR__ . '/public/.htaccess')) {
    echo "<p style='color:green'>✓ public/.htaccess exists</p>";
} else {
    echo "<p style='color:red'>✗ public/.htaccess NOT found</p>";
}

// Test if mod_rewrite is working
echo "<h2>Server Variables</h2>";
echo "<pre>";
print_r($_SERVER);
echo "</pre>";

echo "<h2>Test Links</h2>";
echo "<p><a href='/paddy-monitoring/public/login'>Try direct public/login</a></p>";
echo "<p><a href='/paddy-monitoring/test_routes.php'>Reload this page</a></p>";
