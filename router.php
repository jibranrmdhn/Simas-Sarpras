<?php
/**
 * SIMAS - Built-in Web Server Router for PHP
 * Usage: php -S localhost:3000 router.php
 *
 * Clean URL routing:
 *   /dashboard  -> pages/index.php
 *   /peminjaman -> pages/peminjaman.php
 *   /login      -> pages/login.php
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

// Normalize trailing slashes so relative links keep working
if ($uri !== '/' && str_ends_with($uri, '/')) {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    $normalized = '/' . ltrim(rtrim($uri, '/'), '/');
    header('Location: ' . $normalized . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}

// 1. Root redirect to login
if ($uri === '/') {
    header('Location: /login', true, 302);
    exit;
}

// 1a. Jangan layani database SQLite, file SQL, atau metadata Git secara langsung.
if (preg_match('#^/(?:data|\.git)(?:/|$)#', $uri)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo '403 Forbidden';
    exit;
}

// 1b. Logout: hapus session server lalu kembali ke login
if ($uri === '/logout') {
    require __DIR__ . '/backend-php/logout.php';
    exit;
}

// 2. REST API requests
if (str_starts_with($uri, '/api/')) {
    require __DIR__ . '/backend-php/routes.php';
    exit;
}

// 3. Redirect legacy .html URLs to clean URLs
if (preg_match('#^/(?:pages/)?([a-zA-Z0-9_-]+)\.html$#', $uri, $matches)) {
    $page = strtolower($matches[1]) === 'index' ? 'dashboard' : $matches[1];
    header('Location: /' . $page, true, 301);
    exit;
}

// 4. Redirect direct .php page files to clean URLs
if (preg_match('#^/(?:pages/)?([a-zA-Z0-9_-]+)\.php$#', $uri, $matches)) {
    $page = strtolower($matches[1]) === 'index' ? 'dashboard' : $matches[1];
    header('Location: /' . $page, true, 301);
    exit;
}

// 5. Redirect /index to the dashboard clean URL
if ($uri === '/index') {
    header('Location: /dashboard', true, 301);
    exit;
}

// 6. Clean page routes -> pages/<page>.php
if (preg_match('#^/([a-zA-Z0-9_-]+)$#', $uri, $matches)) {
    $page = $matches[1];
    $file = $page === 'dashboard' ? 'index' : $page;
    $target = __DIR__ . '/pages/' . $file . '.php';

    if (is_file($target)) {
        header('Content-Type: text/html; charset=utf-8');
        require $target;
        exit;
    }
}

// 7. Static file serving (CSS, JS, Images, Assets)
$filePath = __DIR__ . $uri;
if (is_file($filePath)) {
    return false; // Let PHP's built-in webserver serve the file directly
}

// 8. 404 Not Found
http_response_code(404);
echo '404 Not Found: ' . htmlspecialchars($uri);
