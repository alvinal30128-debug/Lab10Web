<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    setFlash("gagal", "Penghapusan harus dilakukan melalui tombol Hapus.");
    redirect("user/index");
}
if (!csrfValid()) { http_response_code(403); exit("Token CSRF tidak valid."); }

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
if ($id === (int)Auth::user()["id"]) {
    setFlash("gagal", "Anda tidak dapat menghapus akun yang sedang dipakai.");
} elseif ($id && $db->deleteUser($id) && $db->affectedRows > 0) {
    setFlash("sukses", "Pengguna berhasil dihapus.");
} else {
    setFlash("gagal", "Pengguna tidak ditemukan atau gagal dihapus.");
}
redirect("user/index");
