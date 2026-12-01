-- Database Praktikum 10 (PHP OOP dan Framework Modular)
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nama   VARCHAR(100) NOT NULL,
    email  VARCHAR(120) NOT NULL UNIQUE,
    alamat TEXT NULL
);

CREATE TABLE IF NOT EXISTS artikel (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    judul      VARCHAR(150) NOT NULL,
    kategori   VARCHAR(50)  NOT NULL DEFAULT 'Umum',
    status     VARCHAR(10)  NOT NULL DEFAULT 'draft',
    isi        TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (nama, email, alamat) VALUES
('Rina Marlina', 'rina@example.com', 'Jl. Merdeka No. 10, Bekasi'),
('Budi Santoso', 'budi@example.com', 'Jl. Sudirman No. 25, Jakarta Selatan'),
('Siti Aminah',  'siti@example.com', 'Griya Asri Blok C3 No. 7, Cikarang');

INSERT INTO artikel (judul, kategori, status, isi) VALUES
('Pengenalan PHP OOP', 'Teknologi', 'publish', 'OOP menyusun program berdasarkan object yang memiliki property dan method.'),
('Tips Belajar Pemrograman Web', 'Pendidikan', 'publish', 'Mulailah dari HTML, CSS, lalu PHP. Latihan rutin lebih penting daripada menghafal.'),
('Draft: Routing dengan .htaccess', 'Teknologi', 'draft', 'Catatan awal tentang front controller dan URL rewrite.');
