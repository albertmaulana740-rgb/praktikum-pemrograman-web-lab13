-- Lab10Web - skema lengkap (Praktikum 10 + 11) untuk instalasi BARU
CREATE DATABASE IF NOT EXISTS lab10web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab10web;

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    UNIQUE KEY uq_users_email (email)
);

INSERT INTO artikel (judul, isi, tanggal) VALUES
('Artikel Contoh', 'Ini artikel contoh dari Praktikum 10.', NOW());
