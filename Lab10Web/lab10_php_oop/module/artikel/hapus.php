<?php
// Hapus hanya lewat POST + token CSRF
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    setFlash("gagal", "Penghapusan harus dilakukan melalui tombol Hapus.");
    redirect("artikel/index");
}
if (!csrfValid()) { http_response_code(403); exit("Token CSRF tidak valid."); }

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
if ($id && $db->delete("artikel", $id) && $db->affectedRows > 0) {
    setFlash("sukses", "Artikel berhasil dihapus.");
} else {
    setFlash("gagal", "Artikel tidak ditemukan atau gagal dihapus.");
}
redirect("artikel/index");
