<?php
/** Latihan 2 - Pengembangan Form (semua tipe field) */
require_once __DIR__ . '/class/Form.php';

$form = new Form("terima_form.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "placeholder" => "Masukkan nama"]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Bekasi, Jawa Barat"]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>body{padding:24px;background:#fff}</style></head>
<body>
<h2>Form Input Mahasiswa</h2>
<p>Tanda <span class="wajib">*</span> = wajib diisi. Select dan textarea memiliki nilai default.</p>
<?php $form->displayForm(); ?>
</body>
</html>
