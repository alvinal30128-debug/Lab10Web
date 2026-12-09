<?php
// Logout: hapus data session, cookie session, lalu hentikan session
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "", time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Mulai session baru (kosong, dengan ID baru) hanya untuk membawa pesan "berhasil logout"
session_id(session_create_id());
session_start();
setFlash("sukses", "Anda berhasil logout.");
redirect("auth/login");
