<?php
/**
 * index.php - Front Controller / Router
 * URL: /lab10_php_oop/artikel/index  (di-rewrite oleh .htaccess ke index.php/artikel/index)
 */
// Cookie session tidak dapat dibaca JavaScript dan tidak dikirim lintas situs
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();     // harus paling awal, sebelum ada output
ob_start();          // agar redirect dari modul tetap bisa dilakukan setelah header dimuat

require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

// Segmen path -> modul dan halaman
$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

// Whitelist route: hanya file di daftar ini yang boleh dimuat
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "user/index"      => __DIR__ . "/module/user/index.php",
    "user/tambah"     => __DIR__ . "/module/user/tambah.php",
    "user/ubah"       => __DIR__ . "/module/user/ubah.php",
    "user/hapus"      => __DIR__ . "/module/user/hapus.php",
    // Praktikum 11
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
];

// Route yang mewajibkan login
$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
];

// Route yang mewajibkan role admin (otorisasi di sisi server)
$adminRoutes = [
    "admin/kelola",
    "user/index",
    "user/tambah",
    "user/ubah",
    "user/hapus",
];

$routeKey   = $module . "/" . $page;
$routeValid = isset($routes[$routeKey]) && count($segments) <= 2;
$db = null;

try {
    $db = new Database();

    // Pemeriksaan akses dilakukan di server sebelum template/modul dimuat
    if ($routeValid) {
        if (in_array($routeKey, $adminRoutes, true)) {
            Auth::requireRole("admin");
        } elseif (in_array($routeKey, $protectedRoutes, true)) {
            Auth::requireLogin();
        }
    }

    include __DIR__ . "/template/header.php";
    if ($routeValid) {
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
