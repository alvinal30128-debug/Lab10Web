-- Migrasi tabel users dari Praktikum 10 ke Praktikum 11 (tabel SUDAH berisi data)
-- Jalankan di database latihan_oop (phpMyAdmin > tab SQL, atau: mysql -u root < migrasi_praktikum11.sql)
USE latihan_oop;

-- 1) Tambah kolom baru. password_hash dibuat NULL dulu karena sudah ada baris lama.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL AFTER email,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password_hash;

-- 2) Isi hash untuk akun lama. Hash di bawah adalah hasil password_hash() dari
--    password DEMO khusus latihan (bukan password asli siapa pun).
UPDATE users SET password_hash = '$2y$10$/XR4dINTLHRRVYAz0sd9uOT4JoLtNtzoNm6VbXFXDlNVkWSJI810.' WHERE password_hash IS NULL;

-- 3) Setelah semua baris terisi, ubah menjadi NOT NULL
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 4) Akun admin untuk pengujian hak akses (role diatur lewat SQL, bukan form publik)
INSERT INTO users (nama, email, password_hash, role, alamat)
VALUES ('Administrator', 'admin@example.com', '$2y$10$/XR4dINTLHRRVYAz0sd9uOT4JoLtNtzoNm6VbXFXDlNVkWSJI810.', 'admin', 'Akun uji admin');

-- email sudah UNIQUE sejak Praktikum 10 (periksa: SHOW INDEX FROM users;)
