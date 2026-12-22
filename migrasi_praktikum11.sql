-- Migrasi untuk project Praktikum 10 yang SUDAH punya tabel users (id, nama, email)
USE lab10web;

-- Kasus tabel masih KOSONG (sesuai modul):
-- ALTER TABLE users
--   ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--   ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Kasus tabel SUDAH berisi data (migrasi bertahap):
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- Isi password_hash akun lama dengan hash (BUKAN teks biasa), mis. dengan skrip PHP
-- password_hash(), atau minta pengguna lama melakukan registrasi ulang. Lalu:
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- Pastikan email unik
ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- Menjadikan akun uji sebagai admin (jalankan manual, jangan lewat form registrasi)
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
