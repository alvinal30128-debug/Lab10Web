<?php
require_once __DIR__ . '/_form.php';
$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$artikel = $id ? $db->get("artikel", $id) : null;

if (!$artikel) {
    setFlash("gagal", "Artikel tidak ditemukan. Pilih artikel dari daftar.");
    redirect("artikel/index");
}

$values = $artikel; $errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfValid()) { http_response_code(403); exit("Token CSRF tidak valid."); }
    [$values, $errors] = validasiArtikel($_POST);
    if (!$errors) {
        if ($db->update("artikel", $id, $values)) {
            setFlash("sukses", "Artikel berhasil diperbarui.");
            redirect("artikel/index");
        }
        $errors["judul"] = "Artikel gagal diperbarui.";
    }
}
?>
<h2>Ubah Artikel</h2>
<?php bangunFormArtikel(url('artikel/ubah', ['id' => $id]), "Perbarui Artikel", $values, $errors)->displayForm(); ?>
<p><a href="<?php echo e(url('artikel/index')); ?>">&larr; Kembali</a></p>
