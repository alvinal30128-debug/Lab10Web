<?php
require_once __DIR__ . '/_form.php';
$values = []; $errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfValid()) { http_response_code(403); exit("Token CSRF tidak valid."); }
    [$values, $errors] = validasiUser($_POST, $db);
    if (!$errors) {
        if ($db->insertUser($values["nama"], $values["email"], $values["alamat"])) {
            setFlash("sukses", "Pengguna berhasil ditambahkan.");
            redirect("user/index");
        }
        $errors["nama"] = "Pengguna gagal disimpan.";
    }
}
?>
<h2>Tambah Pengguna</h2>
<?php bangunFormUser(url('user/tambah'), "Simpan Pengguna", $values, $errors)->displayForm(); ?>
<p><a href="<?php echo e(url('user/index')); ?>">&larr; Kembali</a></p>
