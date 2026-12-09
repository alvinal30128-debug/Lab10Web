<?php
/**
 * Class Auth - memusatkan pemeriksaan status login dan role.
 * Mengasumsikan session sudah dimulai oleh index.php dan helpers.php sudah dimuat.
 */
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function hasRole($role)
    {
        return self::check() && (($_SESSION["user"]["role"] ?? "") === $role);
    }

    // Belum login -> arahkan ke halaman login
    public static function requireLogin()
    {
        if (!self::check()) {
            setFlash("gagal", "Silakan login terlebih dahulu untuk membuka halaman tersebut.");
            redirect("auth/login");
        }
    }

    // Harus login DAN memiliki role tertentu; selain itu server menolak dengan 403
    public static function requireRole($role)
    {
        self::requireLogin();
        if (!self::hasRole($role)) {
            http_response_code(403);
            $routeKey = "403";
            include __DIR__ . "/../template/header.php";
            echo "<h2>403 - Akses ditolak</h2>";
            echo "<p>Anda tidak memiliki hak akses untuk membuka halaman ini.</p>";
            echo '<p><a href="' . e(url("dashboard/index")) . '">Kembali ke dashboard</a></p>';
            include __DIR__ . "/../template/footer.php";
            exit;
        }
    }
}
