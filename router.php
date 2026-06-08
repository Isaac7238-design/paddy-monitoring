<?php
// Emergency Router - Place this in root and access directly

$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Strip /paddy-monitoring/ prefix
$path = preg_replace('#^/paddy-monitoring/?#', '', $path);

// Default to index.php in public
if (empty($path) || $path === '/') {
    $path = 'index.php';
}

// Route to public folder
$target = __DIR__ . '/public/' . $path;

if (file_exists($target)) {
    // Serve the file
    chdir(__DIR__ . '/public');
    require $target;
} else {
    // Fall back to Laravel's index.php (for routing)
    chdir(__DIR__ . '/public');
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SERVER['PHP_SELF'] = '/index.php';
    require __DIR__ . '/public/index.php';
}
