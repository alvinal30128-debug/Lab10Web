-- Database Praktikum 10 & 11 (PHP OOP, Framework Modular, Autentikasi)
-- Untuk database Praktikum 10 yang sudah ada, gunakan migrasi_praktikum11.sql
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'user',
    alamat        TEXT NULL
);

CREATE TABLE IF NOT EXISTS artikel (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    judul      VARCHAR(150) NOT NULL,
    kategori   VARCHAR(50)  NOT NULL DEFAULT 'Umum',
    status     VARCHAR(10)  NOT NULL DEFAULT 'draft',
    isi        TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Akun uji. Password demo (khusus latihan) di-hash dengan password_hash(); tidak ada password teks biasa di database.
INSERT INTO users (nama, email, password_hash, role, alamat) VALUES
('Rina Marlina',  'rina@example.com',  '$2y$10$/XR4dINTLHRRVYAz0sd9uOT4JoLtNtzoNm6VbXFXDlNVkWSJI810.', 'user',  'Jl. Merdeka No. 10, Bekasi'),
('Budi Santoso',  'budi@example.com',  '$2y$10$/XR4dINTLHRRVYAz0sd9uOT4JoLtNtzoNm6VbXFXDlNVkWSJI810.', 'user',  'Jl. Sudirman No. 25, Jakarta Selatan'),
('Siti Aminah',   'siti@example.com',  '$2y$10$/XR4dINTLHRRVYAz0sd9uOT4JoLtNtzoNm6VbXFXDlNVkWSJI810.', 'user',  'Griya Asri Blok C3 No. 7, Cikarang'),
('Administrator', 'admin@example.com', '$2y$10$/XR4dINTLHRRVYAz0sd9uOT4JoLtNtzoNm6VbXFXDlNVkWSJI810.', 'admin', 'Akun uji admin');

INSERT INTO artikel (judul, kategori, status, isi) VALUES
('Pengenalan PHP OOP', 'Teknologi', 'publish', 'OOP menyusun program berdasarkan object yang memiliki property dan method.'),
('Tips Belajar Pemrograman Web', 'Pendidikan', 'publish', 'Mulailah dari HTML, CSS, lalu PHP. Latihan rutin lebih penting daripada menghafal.'),
('Draft: Routing dengan .htaccess', 'Teknologi', 'draft', 'Catatan awal tentang front controller dan URL rewrite.');
