<?php
/** Latihan 3 - Class Database: baca, tambah, hapus dengan prepared statement */
session_start();
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/class/Database.php';

$pesan = ""; $tipe = "";
try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!csrfValid()) {
            $pesan = "Token CSRF tidak valid."; $tipe = "gagal";
        } elseif (($_POST["aksi"] ?? "") === "hapus") {
            $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
            if ($id && $db->deleteUser($id) && $db->affectedRows > 0) { $pesan = "User berhasil dihapus."; $tipe = "sukses"; }
            else { $pesan = "User gagal dihapus."; $tipe = "gagal"; }
        } else {
            $nama  = trim((string)($_POST["nama"] ?? ""));
            $email = trim((string)($_POST["email"] ?? ""));
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid."; $tipe = "gagal";
            } elseif ($db->insertUser($nama, $email)) {
                $pesan = "Data berhasil disimpan."; $tipe = "sukses";
            } else {
                $pesan = "Data gagal disimpan (email mungkin sudah terdaftar)."; $tipe = "gagal";
            }
        }
    }
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $users = [];
    $pesan = "Terjadi kesalahan saat mengakses database."; $tipe = "gagal";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Class Database</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>body{padding:24px;background:#fff} pre{background:#f3f5f7;padding:10px 14px;border-left:4px solid #145a86;font-size:13px;white-space:pre-wrap}
.buruk{border-left-color:#c62828}</style></head>
<body>
<h2>Latihan 3 - Class Database</h2>
<?php if ($pesan): ?><div class="alert alert-<?= $tipe === "sukses" ? "sukses" : "gagal" ?>"><?= e($pesan) ?></div><?php endif; ?>

<h3>Tambah User (insertUser, prepared statement)</h3>
<form method="post" class="form">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <table class="form-table">
        <tr><td class="label">Nama Lengkap</td><td><input type="text" name="nama" required></td></tr>
        <tr><td class="label">Email</td><td><input type="text" name="email" required></td></tr>
        <tr><td colspan="2"><button class="btn" type="submit">Simpan Pengguna</button></td></tr>
    </table>
</form>

<h3>Daftar User (getAllUsers)</h3>
<table class="data">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td>
        <td><form method="post" style="margin:0" onsubmit="return confirm('Hapus user ini?')">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$u["id"] ?>">
            <button class="btn btn-kecil btn-bahaya" type="submit">Hapus</button></form></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$users): ?><tr><td colspan="4">Belum ada data.</td></tr><?php endif; ?>
</table>

<h3>Mengapa input tidak boleh digabung langsung ke SQL?</h3>
<p>Contoh <b>tidak aman</b> (hanya ditampilkan, tidak dijalankan):</p>
<pre class="buruk">$sql = "INSERT INTO users (nama) VALUES ('" . $nama . "')";
// jika $nama = x'); DROP TABLE users; --   =>  SQL berubah menjadi perintah berbahaya</pre>
<p>Contoh <b>aman</b> dengan prepared statement:</p>
<pre>$stmt = $conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nama, $email);   // nilai dikirim terpisah dari SQL</pre>
</body>
</html>
