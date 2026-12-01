# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

Praktikum Pemrograman Web: konsep OOP pada PHP (class, object, visibility), class library **Form** dan **Database**, serta kerangka aplikasi modular dengan front controller, routing whitelist, halaman 404, dan URL rewrite `.htaccess`.

## Deskripsi Project
Aplikasi modular PHP dengan dua modul CRUD (**artikel** dan **user**). Semua halaman memakai template bersama (header, sidebar, footer), form dibangun oleh `class Form`, dan akses data memakai `class Database` (MySQLi + prepared statement). Seluruh permintaan masuk melalui `index.php`.

## Kebutuhan Perangkat
- PHP >= 8.0 dengan ekstensi `mysqli` dan `mbstring`
- MySQL / MariaDB
- Apache (XAMPP / Laragon) dengan `mod_rewrite` aktif, atau PHP built-in server
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke docroot (mis. `C:\xampp\htdocs\lab10_php_oop`).
2. Pastikan Apache dan MySQL sudah **Start**.

## Konfigurasi Database
1. Impor `database.sql` lewat phpMyAdmin (tab **Import**) atau perintah:
   ```
   mysql -u root < database.sql
   ```
   Perintah ini membuat database `latihan_oop` dengan tabel `users` dan `artikel` beserta data contoh.
2. Sesuaikan kredensial pada `lab10_php_oop/config.php` bila perlu (default: host `localhost`, user `root`, password kosong).

## Menjalankan Aplikasi
**Dengan Apache (XAMPP/Laragon)**
- Pastikan `AllowOverride All` dan `mod_rewrite` aktif.
- Jika nama folder bukan `lab10_php_oop`, ubah `RewriteBase` di `.htaccess`.
- Buka `http://localhost/lab10_php_oop/` (otomatis ke `artikel/index`).

**Tanpa Apache (PHP built-in server)**
```
cd lab10_php_oop
php -S localhost:8000 dev-router.php
```
Buka `http://localhost:8000/`. File `dev-router.php` hanya meniru aturan `.htaccess` untuk server bawaan PHP.

**File latihan** (buka langsung): `mobil.php`, `mahasiswa.php` (Latihan 1), `form_input.php` (Latihan 2), `uji_koneksi.php` dan `latihan_database.php` (Latihan 3), `form_user.php` (integrasi Form + Database).

## Struktur Folder
```
Lab10Web/
├── README.md
├── database.sql
├── laporan/                    # laporan praktikum (docx)
├── screenshots/                # bukti pengujian
└── lab10_php_oop/
    ├── .htaccess               # URL rewrite
    ├── config.php              # konfigurasi database
    ├── helpers.php             # e(), url(), flash, CSRF
    ├── index.php               # front controller / router
    ├── dev-router.php          # pengganti .htaccess untuk php -S
    ├── class/
    │   ├── Form.php            # class library Form
    │   └── Database.php        # class library Database
    ├── module/
    │   ├── artikel/            # index, tambah, ubah, hapus (+ _form.php)
    │   └── user/               # index, tambah, ubah, hapus (+ _form.php)
    ├── template/               # header, sidebar, footer
    ├── assets/css/style.css
    └── (file latihan: mobil, mahasiswa, form_input, terima_form,
         uji_koneksi, latihan_database, form_user)
```

## Daftar Route
| URL | File modul | Keterangan |
|---|---|---|
| `/` atau `/artikel/index` | `module/artikel/index.php` | Daftar artikel |
| `/artikel/tambah` | `module/artikel/tambah.php` | Tambah artikel |
| `/artikel/ubah?id=N` | `module/artikel/ubah.php` | Ubah artikel |
| `/artikel/hapus` | `module/artikel/hapus.php` | Hapus artikel (hanya POST) |
| `/user/index` | `module/user/index.php` | Daftar pengguna |
| `/user/tambah` | `module/user/tambah.php` | Tambah pengguna |
| `/user/ubah?id=N` | `module/user/ubah.php` | Ubah pengguna |
| `/user/hapus` | `module/user/hapus.php` | Hapus pengguna (hanya POST) |
| selain di atas | - | Halaman **404** (status HTTP 404) |

## Langkah Pengujian
1. **Latihan 1**: buka `mobil.php` dan `mahasiswa.php`; pastikan perubahan satu object tidak memengaruhi object lain.
2. **Latihan 2**: buka `form_input.php`, isi semua field (termasuk beberapa checkbox), kirim, dan periksa data tampil kembali dengan escaping HTML.
3. **Latihan 3**: buka `uji_koneksi.php` (harus "Koneksi database berhasil."), lalu `latihan_database.php` untuk tambah dan hapus user, termasuk input dengan tanda kutip.
4. **Routing**: buka `/artikel/index`, `/artikel/tambah`, `/artikel/ubah?id=1`, `/user/index`; lalu `/admin/rahasia` dan `/artikel/index/extra` harus menampilkan 404.
5. **CRUD**: tambah, ubah, dan hapus data pada modul artikel dan user; uji data kosong (pesan error muncul tanpa menghapus input), email duplikat, serta hapus lewat URL GET (ditolak).

## Fitur Keamanan
- Whitelist route; input URL tidak pernah dipakai langsung sebagai path file.
- Prepared statement untuk semua operasi yang menerima input; nama tabel/kolom divalidasi.
- Escaping output dengan `htmlspecialchars` (`e()` dan di dalam `class Form`).
- Tambah/ubah/hapus lewat POST dengan token CSRF; detail error database tidak ditampilkan ke pengguna.

## Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| Error koneksi MySQLi tampil sebagai exception di PHP 8.1+ | `mysqli_report(MYSQLI_REPORT_OFF)` di constructor lalu cek `connect_error` dan lempar `RuntimeException` |
| `header()` redirect gagal karena output sudah dikirim template | Gunakan `ob_start()` di `index.php` |
| URL `/artikel/index` tidak terbaca tanpa Apache | Buat `dev-router.php` untuk PHP built-in server |
| Link navigasi salah jika nama folder berbeda | Helper `url()` dan `asset()` berbasis `base_path()` |
| Nilai form hilang saat validasi gagal | `Form::setValues()` dan `Form::setErrors()` |
| Class not found / Cannot redeclare class | Gunakan `require_once` dengan `__DIR__` |

## Catatan
Latihan Pengayaan (class Produk, form artikel lanjutan, modul kategori) belum dikerjakan pada versi ini.
