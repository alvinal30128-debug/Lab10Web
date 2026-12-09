<?php
require_once __DIR__ . '/_form.php';
$values = []; $errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfValid()) { http_response_code(403); exit("Token CSRF tidak valid."); }
    [$values, $errors] = validasiArtikel($_POST);
    if (!$errors) {
        if ($db->insert("artikel", $values)) {
            setFlash("sukses", "Artikel berhasil ditambahkan.");
            redirect("artikel/index");
        }
        $errors["judul"] = "Artikel gagal disimpan. Coba lagi.";
    }
}
?>
<h2>Tambah Artikel</h2>
<?php bangunFormArtikel(url('artikel/tambah'), "Simpan Artikel", $values, $errors)->displayForm(); ?>
<p><a href="<?php echo e(url('artikel/index')); ?>">&larr; Kembali</a></p>
