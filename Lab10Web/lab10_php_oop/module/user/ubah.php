<?php
require_once __DIR__ . '/_form.php';
$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$user = $id ? $db->get("users", $id) : null;
if (!$user) {
    setFlash("gagal", "Pengguna tidak ditemukan.");
    redirect("user/index");
}

$values = $user; $errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfValid()) { http_response_code(403); exit("Token CSRF tidak valid."); }
    [$values, $errors] = validasiUser($_POST, $db, $id);
    if (!$errors) {
        if ($db->update("users", $id, $values)) {
            setFlash("sukses", "Data pengguna berhasil diperbarui.");
            redirect("user/index");
        }
        $errors["nama"] = "Pengguna gagal diperbarui.";
    }
}
?>
<h2>Ubah Pengguna</h2>
<?php bangunFormUser(url('user/ubah', ['id' => $id]), "Perbarui Pengguna", $values, $errors)->displayForm(); ?>
<p><a href="<?php echo e(url('user/index')); ?>">&larr; Kembali</a></p>
