<?php
// module/user/_form.php - helper form & validasi pengguna (khusus admin; dipakai tambah dan ubah)

function bangunFormUser($action, $submit, array $values = [], array $errors = [], $passwordWajib = true)
{
    $form = new Form($action, $submit);
    $form->setCsrf(csrfToken());
    $form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
    $form->addField("email", "Email", "email", [], ["required" => true]);
    $form->addField("password", $passwordWajib ? "Password" : "Password Baru", "password", [],
        ["required" => $passwordWajib, "minlength" => 8, "autocomplete" => "new-password",
         "placeholder" => $passwordWajib ? "" : "Kosongkan jika tidak diubah"]);
    $form->addField("role", "Role", "select", ["user" => "user", "admin" => "admin"], ["default" => "user"]);
    $form->addField("alamat", "Alamat", "textarea");
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

function validasiUser(array $post, Database $db, $exceptId = 0, $passwordWajib = true)
{
    $data = [
        "nama"   => trim((string)($post["nama"] ?? "")),
        "email"  => trim((string)($post["email"] ?? "")),
        "role"   => (string)($post["role"] ?? "user"),
        "alamat" => trim((string)($post["alamat"] ?? "")),
    ];
    $password = (string)($post["password"] ?? "");
    $err = [];
    if ($data["nama"] === "") $err["nama"] = "Nama wajib diisi.";
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $err["email"] = "Format email tidak valid.";
    elseif ($db->exists("users", "email", $data["email"], $exceptId)) $err["email"] = "Email sudah terdaftar.";
    if (!in_array($data["role"], ["user", "admin"], true)) $err["role"] = "Role tidak valid.";
    if ($passwordWajib || $password !== "") {
        if (strlen($password) < 8) $err["password"] = "Password minimal 8 karakter.";
        else $data["password_hash"] = password_hash($password, PASSWORD_DEFAULT);
    }
    return [$data, $err];
}
