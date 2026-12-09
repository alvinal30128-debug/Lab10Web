<?php
// Registrasi publik. Role TIDAK dapat dipilih dari form: selalu "user" (diatur di Database::registerUser).
if (Auth::check()) redirect("dashboard/index");

$values = []; $errors = []; $pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfValid()) { http_response_code(403); exit("Token CSRF tidak valid."); }

    $nama       = trim((string)($_POST["nama"] ?? ""));
    $email      = trim((string)($_POST["email"] ?? ""));
    $password   = (string)($_POST["password"] ?? "");
    $konfirmasi = (string)($_POST["konfirmasi"] ?? "");
    $values = ["nama" => $nama, "email" => $email];   // password tidak pernah diisi ulang

    if ($nama === "") $errors["nama"] = "Nama wajib diisi.";
    elseif (mb_strlen($nama) > 100) $errors["nama"] = "Nama maksimal 100 karakter.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors["email"] = "Format email tidak valid.";
    if (strlen($password) < 8) $errors["password"] = "Password minimal 8 karakter.";
    elseif ($password !== $konfirmasi) $errors["konfirmasi"] = "Konfirmasi password tidak sama.";

    if (!$errors) {
        try {
            if ($db->findUserByEmail($email)) {
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    setFlash("sukses", "Registrasi berhasil. Silakan login.");
                    redirect("auth/login");
                }
                // gagal (mis. email terdaftar bersamaan lewat unique index)
                $pesan = "Registrasi gagal. Email mungkin sudah terdaftar.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

$form = new Form(url("auth/register"), "Daftar");
$form->setCsrf(csrfToken());
$form->addField("nama", "Nama", "text", [], ["required" => true, "autocomplete" => "name"]);
$form->addField("email", "Email", "email", [], ["required" => true, "autocomplete" => "email"]);
$form->addField("password", "Password", "password", [], ["required" => true, "minlength" => 8, "autocomplete" => "new-password"]);
$form->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true, "minlength" => 8, "autocomplete" => "new-password"]);
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan): ?><div class="alert alert-gagal"><?php echo e($pesan); ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?php echo e(url('auth/login')); ?>">Sudah punya akun? Login</a></p>
