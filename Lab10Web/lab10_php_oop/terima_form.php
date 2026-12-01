<?php
/** Latihan 2 - halaman penerima POST: menampilkan kembali data dengan escaping HTML */
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$data = [];
$err  = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["nama"]          = trim((string)($_POST["nama"] ?? ""));
    $data["email"]         = trim((string)($_POST["email"] ?? ""));
    $data["tgl_lahir"]     = (string)($_POST["tgl_lahir"] ?? "");
    $data["jenis_kelamin"] = (string)($_POST["jenis_kelamin"] ?? "");
    $data["agama"]         = (string)($_POST["agama"] ?? "");
    $data["hobi"]          = is_array($_POST["hobi"] ?? null) ? $_POST["hobi"] : [];
    $data["alamat"]        = trim((string)($_POST["alamat"] ?? ""));

    if ($data["nama"] === "") $err[] = "Nama wajib diisi.";
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $err[] = "Email tidak valid.";
    if (empty($_POST["pass"])) $err[] = "Password wajib diisi.";
    if (!in_array($data["jenis_kelamin"], ["L", "P"], true)) $err[] = "Pilih jenis kelamin.";
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data["tgl_lahir"])) $err[] = "Tanggal lahir tidak valid.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Hasil Form</title>
<style>body{font-family:Arial,sans-serif;margin:24px} table{border-collapse:collapse} td,th{border:1px solid #cfd8dc;padding:8px 14px;text-align:left} th{background:#eaf2f8} .err{color:#b71c1c}</style></head>
<body>
<h2>Data yang Diterima</h2>
<?php if (!$data): ?>
    <p>Tidak ada data dikirim. <a href="form_input.php">Kembali ke form</a></p>
<?php elseif ($err): ?>
    <ul class="err"><?php foreach ($err as $m) echo '<li>' . e($m) . '</li>'; ?></ul>
    <a href="form_input.php">Kembali ke form</a>
<?php else: ?>
    <table>
        <tr><th>Nama</th><td><?= e($data["nama"]) ?></td></tr>
        <tr><th>Email</th><td><?= e($data["email"]) ?></td></tr>
        <tr><th>Password</th><td><i>(diterima, tidak ditampilkan)</i></td></tr>
        <tr><th>Tanggal Lahir</th><td><?= e($data["tgl_lahir"]) ?></td></tr>
        <tr><th>Jenis Kelamin</th><td><?= $data["jenis_kelamin"] === "L" ? "Laki-laki" : "Perempuan" ?></td></tr>
        <tr><th>Agama</th><td><?= e($data["agama"]) ?></td></tr>
        <tr><th>Hobi (checkbox, banyak nilai)</th><td><?= e(implode(", ", $data["hobi"]) ?: "-") ?></td></tr>
        <tr><th>Alamat</th><td><?= nl2br(e($data["alamat"])) ?></td></tr>
    </table>
    <p><a href="form_input.php">Isi lagi</a></p>
<?php endif; ?>
</body>
</html>
