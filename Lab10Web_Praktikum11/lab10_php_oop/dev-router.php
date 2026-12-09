<?php
/**
 * dev-router.php - HANYA untuk PHP built-in server (tanpa Apache), meniru .htaccess.
 * Jalankan: php -S localhost:8000 dev-router.php
 */
$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $uri;

if ($uri !== '/' && is_file($file)) {
    return false; // file nyata (CSS, PHP latihan) dilayani langsung
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PATH_INFO']   = preg_replace('#^/index\.php#', '', $uri);
if ($_SERVER['PATH_INFO'] === '/') unset($_SERVER['PATH_INFO']);
require __DIR__ . '/index.php';
