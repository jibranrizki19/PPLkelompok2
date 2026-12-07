<?php
/**
 * Local Development Router for PHP Built-in Server:
 *   php -S 127.0.0.1:8000 router.php
 */
$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$file = __DIR__ . $uri;

// Route /api/* to api/index.php
if (str_starts_with($uri, '/api')) {
    require __DIR__ . '/api/index.php';
    return true;
}

// Serve existing static files directly
if ($uri !== '/' && is_file($file)) {
    return false;
}

// Serve clean URLs without .php extension
if ($uri !== '/' && is_file($file . '.php')) {
    require $file . '.php';
    return true;
}

// Default to index.php
if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/index.php';
    return true;
}

// 404 fallback
require __DIR__ . '/pages/404.php';
return true;
