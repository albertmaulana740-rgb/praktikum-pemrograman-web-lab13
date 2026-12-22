# Lab10Web — Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Lanjutan dari **Praktikum 10 (PHP OOP dan Framework Modular)**. Project yang sama
dikembangkan dengan fitur **registrasi, login, logout, session, dan hak akses (role)**
tanpa membuat aplikasi baru.

| | |
|---|---|
| Nama | _isi nama Anda_ |
| NIM | _isi NIM Anda_ |
| Kelas | _isi kelas Anda_ |
| Mata Kuliah | Pemrograman Web — S1 Teknik Informatika |

## Fitur

- Registrasi pengguna (validasi server-side, email unik, password di-hash dengan `password_hash()`)
- Login dengan `password_verify()` + `session_regenerate_id(true)`
- Logout (hapus data session, cookie session, `session_destroy()`)
- Dashboard dan halaman profil (data dari session)
- Proteksi route di sisi server (`protectedRoutes`) + otorisasi berbasis role (`admin/kelola`)
- CRUD artikel dari Praktikum 10 tetap berjalan; tambah/ubah/hapus kini wajib login
- Menu sidebar berubah sesuai status login dan role

## Struktur Direktori

```
Lab10Web/
├── .htaccess
├── config.php
├── index.php                 # front controller + routing whitelist
├── database.sql              # skema lengkap (instalasi baru)
├── migrasi_praktikum11.sql   # ALTER untuk project Praktikum 10 yang sudah ada
├── assets/style.css
├── class/
│   ├── Database.php          # + findUserByEmail(), registerUser(), getAllUsers()
│   ├── Form.php
│   └── Auth.php              # [BARU] check, user, requireLogin, requireRole
├── module/
│   ├── artikel/              # index, tambah, ubah, hapus (Praktikum 10)
│   ├── auth/                 # [BARU] register, login, logout
│   ├── dashboard/            # [BARU] index
│   ├── profil/               # [BARU] index (latihan 4)
│   └── admin/                # [BARU] kelola (latihan 5, role admin)
├── template/                 # header, sidebar, footer
└── docs/                     # screenshot + hasil pengujian
```

## Cara Menjalankan

1. Salin folder `Lab10Web` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Aktifkan **Apache** (dengan `mod_rewrite`) dan **MySQL/MariaDB**.
3. Impor database:
   - Instalasi baru: impor `database.sql` melalui phpMyAdmin.
   - Sudah punya tabel `users` dari Praktikum 10: jalankan `migrasi_praktikum11.sql`.
4. Sesuaikan `config.php` (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
5. Jika nama folder bukan `Lab10Web`, ubah **dua tempat**: `BASE_URL` di `config.php` dan
   `RewriteBase` di `.htaccess`.
6. Buka `http://localhost/Lab10Web/`.

## Konfigurasi Database

Default: host `localhost`, user `root`, password kosong, database `lab10web`.
Nilai dapat diubah di `config.php` atau lewat environment variable
`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `BASE_URL`.

## Skema Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT AUTO_INCREMENT | Primary key |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(150) | **UNIQUE** (`uq_users_email`) |
| `password_hash` | VARCHAR(255) | Hasil `password_hash()` (bukan password asli) |
| `role` | VARCHAR(20) | Default `user`; `admin` hanya diatur manual lewat SQL |

Perubahan dari Praktikum 10: penambahan kolom `password_hash` dan `role`, serta indeks unik email.

## Daftar Route

URL berbentuk `/Lab10Web/{modul}/{halaman}`. Router memakai **whitelist**.

| Route | Akses | Keterangan |
|---|---|---|
| `artikel/index` | Publik | Daftar artikel (tombol aksi hanya tampil saat login) |
| `artikel/tambah` | **Login** | Tambah artikel |
| `artikel/ubah?id=N` | **Login** | Ubah artikel |
| `artikel/hapus` | **Login** (POST) | Hapus artikel |
| `auth/register` | Publik | Registrasi (role selalu `user`) |
| `auth/login` | Publik | Login |
| `auth/logout` | Publik | Logout |
| `dashboard/index` | **Login** | Dashboard |
| `profil/index` | **Login** | Profil dari session |
| `admin/kelola` | **Login + role `admin`** | Daftar pengguna; non-admin menerima 403 |
| _lainnya_ | — | 404 |

## Akun Uji (tanpa password asli di repository)

Tidak ada akun yang disertakan dalam repository. Cara membuat akun uji:

1. Daftar lewat `/auth/register` (mis. `admin@example.com`) dengan password pilihan sendiri.
2. Jadikan admin melalui phpMyAdmin / MySQL:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

## Pengujian

Seluruh 12 skenario modul diuji otomatis (PHP 8.3 + MariaDB 10.11) dan lulus.
Log lengkap: [`docs/hasil_pengujian.txt`](hasil_pengujian.txt).

| No | Skenario | Hasil |
|---|---|---|
| 1 | Akses `/auth/register` | Form tampil ✅ |
| 2 | Data kosong / email tidak valid | Ditolak server ✅ |
| 3 | Password < 8 karakter | Ditolak ✅ |
| 4 | Email sudah digunakan | "Email sudah terdaftar." ✅ |
| 5 | Registrasi valid | Tersimpan; password berupa hash `$2y$10$…` (60 karakter) ✅ |
| 6 | Login password salah | Pesan umum ✅ |
| 7 | Login benar | Session dibuat, redirect ke dashboard ✅ |
| 8 | Dashboard tanpa login | Redirect (302) ke login ✅ |
| 9 | Refresh dashboard | Tetap login ✅ |
| 10 | Logout lalu akses dashboard | Ditolak, redirect ke login ✅ |
| 11 | Route tak terdaftar | 404 ✅ |
| 12 | Role `user` membuka route admin | 403 ✅ (role `admin` → 200) |

Pengujian tambahan: session ID berubah setelah login, cookie `HttpOnly`, field `role` pada
form registrasi diabaikan, hapus lewat GET ditolak (405), HTML pada judul artikel di-escape.

## Screenshot

| | |
|---|---|
| ![Struktur](screenshots/01_struktur_direktori.png) | ![Form registrasi](screenshots/02_form_registrasi.png) |
| ![Validasi](screenshots/03_registrasi_validasi_password.png) | ![Registrasi berhasil](screenshots/04_registrasi_berhasil.png) |
| ![Hash](screenshots/06_hash_password_database.png) | ![Login gagal](screenshots/07_login_gagal.png) |
| ![Tanpa login](screenshots/08_akses_dashboard_tanpa_login.png) | ![Dashboard](screenshots/09_login_berhasil_dashboard.png) |
| ![Artikel](screenshots/11_daftar_artikel_login.png) | ![Profil](screenshots/12_profil.png) |
| ![403](screenshots/13_role_user_ditolak_403.png) | ![404](screenshots/14_route_tidak_terdaftar_404.png) |
| ![Logout](screenshots/15_logout.png) | ![Admin](screenshots/17_role_admin_kelola.png) |

## Keamanan yang Diterapkan

- `password_hash()` / `password_verify()`; password dan hash tidak disimpan di session
- Prepared statement pada semua query yang menerima input
- `session_start()` paling awal; `session_regenerate_id(true)` setelah login; cookie `HttpOnly` + `SameSite=Lax`
- Pemeriksaan login/role di router (server-side), bukan hanya menyembunyikan menu
- Router whitelist; path file tidak dibentuk dari input URL
- `htmlspecialchars()` untuk semua data yang ditampilkan
- Pesan login gagal bersifat umum; admin tidak dapat dipilih saat registrasi
- Penghapusan data memakai metode POST

**Catatan produksi:** logout masih berupa route GET sesuai modul; pada aplikasi nyata gunakan POST + token CSRF,
HTTPS, dan flag cookie `Secure`.

## Kendala dan Solusi

1. **`Headers already sent` saat redirect.** `index.php` meng-include `template/header.php`
   (menghasilkan HTML) *sebelum* modul dijalankan, sedangkan login/logout/hapus memanggil
   `header("Location: ...")` di dalam modul. **Solusi:** `ob_start()` setelah `session_start()` di `index.php`.
2. **URL `/Lab10Web/` tertanam di banyak file** sehingga rawan salah jika nama folder berbeda.
   **Solusi:** konstanta `BASE_URL` di `config.php` dipakai di Auth, modul, dan template.
3. **Route hapus berbasis GET** rentan terpicu tanpa sengaja (mis. oleh link/prefetch).
   **Solusi:** `artikel/hapus` hanya menerima POST dan dilindungi login.

## Referensi

- PHP Manual — [Sessions](https://www.php.net/manual/en/book.session.php),
  [password_hash()](https://www.php.net/manual/en/function.password-hash.php),
  [password_verify()](https://www.php.net/manual/en/function.password-verify.php),
  [MySQLi Prepared Statements](https://www.php.net/manual/en/mysqli.quickstart.preparedstatements.php)
- Modul Praktikum 10 dan 11, Pemrograman Web.
