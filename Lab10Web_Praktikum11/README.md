# Lab10Web - Praktikum 10 & 11

Project Praktikum Pemrograman Web yang berkembang dari satu base project:

- **Praktikum 10** - PHP OOP dan Framework Modular (class `Form`, class `Database`, front controller, routing whitelist, template, `.htaccess`).
- **Praktikum 11** - Autentikasi dan Manajemen Sesi (registrasi, login, logout, session, proteksi route, hak akses role). Dikerjakan pada branch `praktikum-11`.

## Deskripsi Project
Aplikasi modular PHP dengan modul **artikel** (CRUD), **user** (CRUD pengguna, khusus admin), **auth** (registrasi, login, logout), **dashboard**, dan **admin**. Semua permintaan masuk lewat `index.php` (front controller) dengan route whitelist. Pada Praktikum 11, halaman tertentu hanya dapat dibuka setelah login dan halaman admin hanya untuk role `admin`; pemeriksaan dilakukan di sisi server oleh class `Auth`.

## Kebutuhan Perangkat
- PHP >= 8.0 dengan ekstensi `mysqli` (mysqlnd) dan `mbstring`
- MySQL / MariaDB
- Apache (XAMPP / Laragon) dengan `mod_rewrite` aktif, atau PHP built-in server
- Browser dan Visual Studio Code

## Instalasi dan Konfigurasi Database
1. Salin folder `lab10_php_oop` ke docroot (mis. `C:\xampp\htdocs\lab10_php_oop`), lalu **Start** Apache dan MySQL.
2. Pilih salah satu:
   - **Instalasi baru:** impor `database.sql` (phpMyAdmin > Import, atau `mysql -u root < database.sql`). Skema sudah memuat kolom `password_hash` dan `role`.
   - **Sudah punya database Praktikum 10 (berisi data):** jalankan `migrasi_praktikum11.sql`. Skrip menambah kolom secara bertahap (`password_hash` dibuat nullable, diisi hash, lalu diubah menjadi `NOT NULL`) dan menambah akun admin uji.
3. Sesuaikan kredensial di `lab10_php_oop/config.php` bila perlu (default: `localhost`, `root`, password kosong, database `latihan_oop`).
4. Jika nama folder bukan `lab10_php_oop`, ubah `RewriteBase` di `.htaccess`.

## Menjalankan Aplikasi
**Apache:** buka `http://localhost/lab10_php_oop/`.

**Tanpa Apache (PHP built-in server):**
```
cd lab10_php_oop
php -S localhost:8000 dev-router.php
```
`dev-router.php` hanya meniru aturan `.htaccess` untuk server bawaan PHP.

## Skema Tabel `users` (Praktikum 11)
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PRIMARY KEY, AUTO_INCREMENT | |
| `nama` | VARCHAR(100), NOT NULL | |
| `email` | VARCHAR(120), NOT NULL, **UNIQUE** | |
| `password_hash` | VARCHAR(255), NOT NULL | hasil `password_hash()`; tidak ada password teks biasa |
| `role` | VARCHAR(20), NOT NULL, default `'user'` | `user` atau `admin` |
| `alamat` | TEXT, NULL | dari Praktikum 10 |

## Akun Uji
Seluruh akun uji memakai **password demo khusus latihan** (`Demo12345`) yang disimpan dalam bentuk hash. Password ini bukan password asli siapa pun; jangan dipakai di luar lingkungan praktikum.

| Email | Role |
|---|---|
| `admin@example.com` | admin |
| `rina@example.com`, `budi@example.com`, `siti@example.com` | user |

Registrasi publik selalu menghasilkan role `user`. Role `admin` hanya dapat diatur lewat database atau halaman CRUD pengguna yang sendiri dibatasi untuk admin:
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

## Daftar Route
| URL | Akses | Keterangan |
|---|---|---|
| `/` atau `/artikel/index` | publik | Daftar artikel (tombol aksi hanya tampil bila login) |
| `/auth/register` | publik | Registrasi (role otomatis `user`) |
| `/auth/login` | publik | Login |
| `/auth/logout` | publik | Logout (hapus session dan cookie) |
| `/dashboard/index` | **login** | Dashboard (data dari session) |
| `/artikel/tambah` | **login** | Tambah artikel |
| `/artikel/ubah?id=N` | **login** | Ubah artikel |
| `/artikel/hapus` | **login** | Hapus artikel (hanya POST + CSRF) |
| `/admin/kelola` | **admin** | Daftar pengguna dan role |
| `/user/index`, `/user/tambah`, `/user/ubah?id=N`, `/user/hapus` | **admin** | CRUD pengguna |
| selain di atas | - | 404; role tidak cukup = 403; belum login = dialihkan ke login |

## Struktur Folder
```
Lab10Web/
├── README.md
├── database.sql                  # instalasi baru (P10 + P11)
├── migrasi_praktikum11.sql       # [P11] migrasi database P10 yang sudah berisi data
├── laporan/                      # Laporan_Praktikum_10.docx, Laporan_Praktikum_11.docx
├── screenshots/                  # bukti P10; praktikum-11/ untuk P11
└── lab10_php_oop/
    ├── .htaccess, config.php, helpers.php, index.php, dev-router.php
    ├── class/   Database.php (diperluas), Form.php, Auth.php [P11]
    ├── module/
    │   ├── artikel/   index, tambah, ubah, hapus (+ _form.php)
    │   ├── user/      index, tambah, ubah, hapus (+ _form.php)  -> khusus admin
    │   ├── auth/      register, login, logout        [P11]
    │   ├── dashboard/ index                          [P11]
    │   └── admin/     kelola                         [P11]
    ├── template/  header, sidebar (menu sesuai status login), footer
    ├── assets/css/style.css
    └── file latihan P10 (mobil, mahasiswa, form_input, terima_form, uji_koneksi, latihan_database, form_user)
```

## Perubahan pada Praktikum 11
- `class/Database.php`: method `findUserByEmail()` dan `registerUser()`; `insertUser()` kini mengisi `password_hash`.
- `class/Auth.php`: `check()`, `user()`, `hasRole()`, `requireLogin()`, `requireRole()`.
- `index.php`: `session_start()` paling awal (cookie HttpOnly + SameSite), route autentikasi, daftar `$protectedRoutes` dan `$adminRoutes`.
- `module/auth/`, `module/dashboard/`, `module/admin/`: modul baru.
- `template/sidebar.php`: menu berbeda untuk tamu, user, dan admin.
- `module/artikel/*` dan `module/user/*`: dibatasi akses; form pengguna menambah password dan role.

## Skenario Pengujian
| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka `/auth/register` | Form registrasi tampil |
| 2 | Data kosong / email tidak valid | Ditolak validasi server |
| 3 | Password < 8 karakter | Ditolak |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar" |
| 5 | Registrasi valid | Tersimpan; `password_hash` berformat `$2y$...` di database |
| 6 | Login password salah | Ditolak dengan pesan umum |
| 7 | Login benar | Session dibuat, dashboard terbuka |
| 8 | Dashboard tanpa login | Dialihkan ke login |
| 9 | Refresh dashboard | Tetap login |
| 10 | Logout lalu buka dashboard | Session berakhir, akses ditolak |
| 11 | Route tidak terdaftar | 404 |
| 12 | Role user membuka route admin | 403 |

Hasil dan screenshot tiap skenario ada di `laporan/Laporan_Praktikum_11.docx`.

## Fitur Keamanan
- `password_hash()` / `password_verify()`; password dan hash tidak disimpan di session.
- `session_regenerate_id(true)` setelah login; session dan cookie dihapus saat logout; cookie `HttpOnly` + `SameSite=Lax`.
- Pesan login gagal bersifat umum (tidak membocorkan apakah email terdaftar).
- Prepared statement, escaping output (`e()`), token CSRF pada form tambah/ubah/hapus/login/registrasi.
- Whitelist route; otorisasi (login dan role) diperiksa di server, bukan hanya dengan menyembunyikan menu.
- Role tidak dapat dipilih pada registrasi publik.

## Git: Branch Praktikum 11
```
git checkout -b praktikum-11
git add .
git commit -m "Praktikum 11: autentikasi dan manajemen sesi"
git push -u origin praktikum-11
```

## Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| Tabel `users` Praktikum 10 sudah berisi data sehingga `password_hash NOT NULL` tidak bisa langsung ditambahkan | Migrasi bertahap: kolom dibuat nullable, diisi hash demo, lalu diubah menjadi `NOT NULL` (`migrasi_praktikum11.sql`) |
| Latihan 3 (`insertUser`) gagal setelah `password_hash` menjadi `NOT NULL` | `insertUser()` memberi hash dari string acak bila password tidak diberikan, sehingga akun tersebut tidak dapat dipakai login |
| Pesan "berhasil logout" hilang karena session baru memakai ID lama | `session_id(session_create_id())` sebelum `session_start()` pada logout |
| URL redirect `/Lab10Web/...` pada contoh modul tidak cocok dengan nama folder | Memakai helper `url()` berbasis `base_path()` |
| Redirect gagal karena template sudah mengirim output | `ob_start()` di `index.php` dan pemeriksaan akses sebelum template dimuat |

## Catatan Keterbatasan
- Logout dilakukan lewat route GET sesuai modul; untuk produksi sebaiknya POST + CSRF.
- `.htaccess` belum diuji pada Apache (pengujian memakai PHP built-in server dengan `dev-router.php`).
