<?php
/**
 * index.php - Front Controller / Router
 * URL: /lab10_php_oop/artikel/index  (di-rewrite oleh .htaccess ke index.php/artikel/index)
 */
session_start();
ob_start(); // agar redirect dari modul tetap bisa dilakukan setelah header dimuat

require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

// Segmen path -> modul dan halaman
$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

// Whitelist route: hanya file di daftar ini yang boleh dimuat
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",
    "user/index"     => __DIR__ . "/module/user/index.php",
    "user/tambah"    => __DIR__ . "/module/user/tambah.php",
    "user/ubah"      => __DIR__ . "/module/user/ubah.php",
    "user/hapus"     => __DIR__ . "/module/user/hapus.php",
];

$routeKey = $module . "/" . $page;
$db = null;

try {
    $db = new Database();

    include __DIR__ . "/template/header.php";
    if (isset($routes[$routeKey]) && count($segments) <= 2) {
        require $routes[$routeKey];
    } else {
        http_response_code(404);
        echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
        echo '<p><a href="' . e(url('artikel/index')) . '">Kembali ke daftar artikel</a></p>';
    }
    include __DIR__ . "/template/footer.php";
} catch (RuntimeException $ex) {
    ob_clean();
    http_response_code(500);
    echo "Terjadi kesalahan pada koneksi database.";
}
if ($db) $db->close();
ob_end_flush();
