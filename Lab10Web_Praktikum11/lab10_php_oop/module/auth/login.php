<?php
// Login: ambil user berdasarkan email, periksa password dengan password_verify()
if (Auth::check()) redirect("dashboard/index");

$pesan = ""; $values = [];
// Hash pembanding agar waktu respons relatif sama saat email tidak ditemukan
$hashPalsu = '$2y$10$OR0Agd1U2fmvLmWhcu0iZOVouGsDjcoAeQqYAaU/TAtRyYcCI6dHu';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfValid()) { http_response_code(403); exit("Token CSRF tidak valid."); }

    $email    = trim((string)($_POST["email"] ?? ""));
    $password = (string)($_POST["password"] ?? "");
    $values   = ["email" => $email];

    try {
        $user  = $db->findUserByEmail($email);
        $hash  = $user["password_hash"] ?? $hashPalsu;
        $cocok = password_verify($password, $hash);

        if ($user && $cocok) {
            session_regenerate_id(true);          // cegah session fixation
            $_SESSION["user"] = [                 // tanpa password / password_hash
                "id"    => (int)$user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"],
            ];
            redirect("dashboard/index");
        }
        $pesan = "Email atau password tidak sesuai.";   // pesan umum
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}

$form = new Form(url("auth/login"), "Login");
$form->setCsrf(csrfToken());
$form->addField("email", "Email", "email", [], ["required" => true, "autocomplete" => "email"]);
$form->addField("password", "Password", "password", [], ["required" => true, "autocomplete" => "current-password"]);
$form->setValues($values);
?>
<h2>Login</h2>
<?php if ($pesan): ?><div class="alert alert-gagal"><?php echo e($pesan); ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?php echo e(url('auth/register')); ?>">Belum punya akun? Registrasi</a></p>
