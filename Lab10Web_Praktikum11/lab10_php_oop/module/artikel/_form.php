<?php
// module/artikel/_form.php - helper form & validasi artikel (dipakai tambah dan ubah)
// Bukan route; hanya dimuat oleh tambah.php dan ubah.php.

function opsiKategori() {
    return ["Teknologi" => "Teknologi", "Pendidikan" => "Pendidikan", "Umum" => "Umum"];
}

function bangunFormArtikel($action, $submit, array $values = [], array $errors = [])
{
    $form = new Form($action, $submit);
    $form->setCsrf(csrfToken());
    $form->addField("judul", "Judul", "text", [], ["required" => true, "placeholder" => "Judul artikel"]);
    $form->addField("kategori", "Kategori", "select", opsiKategori(), ["default" => "Umum"]);
    $form->addField("status", "Status", "radio", ["draft" => "Draft", "publish" => "Publish"], ["default" => "draft"]);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

// Mengembalikan [data bersih, daftar error per field]
function validasiArtikel(array $post)
{
    $data = [
        "judul"    => trim((string)($post["judul"] ?? "")),
        "kategori" => (string)($post["kategori"] ?? ""),
        "status"   => (string)($post["status"] ?? ""),
        "isi"      => trim((string)($post["isi"] ?? "")),
    ];
    $err = [];
    if ($data["judul"] === "") $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($data["judul"]) > 150) $err["judul"] = "Judul maksimal 150 karakter.";
    if (!array_key_exists($data["kategori"], opsiKategori())) $err["kategori"] = "Kategori tidak valid.";
    if (!in_array($data["status"], ["draft", "publish"], true)) $err["status"] = "Pilih status artikel.";
    if ($data["isi"] === "") $err["isi"] = "Isi artikel wajib diisi.";
    return [$data, $err];
}
