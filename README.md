# Lab10Web — Praktikum 13: Testing, Debugging, Performa, dan Usability

Aplikasi web **PHP OOP + MySQL** dengan autentikasi, CRUD artikel, serta **pencarian dan pagination AJAX**.
Lanjutan dari [Praktikum 10–11](docs/README_Praktikum_11.md).

| | |
|---|---|
| **Nama** | _isi nama Anda_ |
| **NIM** | _isi NIM Anda_ |
| **Kelas** | _isi kelas Anda_ |
| **Dosen** | _isi nama dosen_ |
| **Mata Kuliah** | Pemrograman Web — S1 Teknik Informatika |

## Daftar Isi

- [Fitur](#fitur)
- [Struktur folder](#struktur-folder)
- [Instalasi](#instalasi)
- [Langkah pengerjaan](#langkah-pengerjaan)
- [Tampilan aplikasi](#tampilan-aplikasi)
- [Hasil pengujian](#hasil-pengujian)
- [Audit performa](#audit-performa)
- [Evaluasi usability](#evaluasi-usability)
- [Keterbatasan](#keterbatasan)

## Fitur

- Registrasi, login, logout, session, dan hak akses `user`/`admin`
- Tambah, ubah, dan hapus artikel (wajib login)
- Pencarian judul dan isi tanpa reload (Fetch API + debounce)
- Pagination 5/10/20 data dan urutan terbaru/terlama
- Token CSRF, prepared statement, dan validasi input di server

## Struktur Folder

```
Lab10Web/
├── api/artikel-list.php        # endpoint JSON (baru)
├── assets/js/artikel-list.js   # AJAX, debounce, pagination (baru)
├── assets/style.css
├── class/                      # Auth, Database, Form, Csrf (baru)
├── module/                     # admin, artikel, auth, dashboard, profil
├── template/                   # header, sidebar, footer
├── database/data_uji.sql       # 200 artikel uji
├── tests/uji.py                # uji otomatis
├── docs/                       # laporan, screenshot, hasil uji
├── config.php
├── database.sql
└── index.php                   # front controller + routing
```

## Instalasi

**Kebutuhan:** XAMPP atau Laragon (PHP dengan `mysqli` dan `mbstring`, MySQL/MariaDB, Apache `mod_rewrite`).

1. Clone ke folder `htdocs`. Ganti `USERNAME` dengan akun GitHub Anda.
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/USERNAME/Lab10Web.git
   ```
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, lalu **Import** `database.sql` (untuk instalasi baru).
4. Import `database/data_uji.sql` **satu kali** untuk 200 artikel uji.
5. Periksa `config.php`. Bawaannya user `root` tanpa password.
6. Buka `http://localhost/Lab10Web/`.

Jika nama folder bukan `Lab10Web`, ubah `BASE_URL` di `config.php` dan `RewriteBase` di `.htaccess`.

Untuk membuat admin, registrasi dulu lalu jalankan:
```sql
UPDATE users SET role = 'admin' WHERE email = 'email-anda@example.com';
```

## Langkah Pengerjaan

### Langkah 1 — Menguji kondisi awal

Aplikasi Praktikum 11 diuji dengan 200 data uji. Temuannya:

| Masalah | Cara memicu |
|---|---|
| Fatal error dan path server tampil | Judul 300 karakter |
| Fatal error | Field dikirim sebagai array (`judul[]`) |
| Tidak ada perlindungan CSRF | POST hapus tanpa token diterima |
| Semua artikel dimuat sekaligus | Membuka daftar berisi 201 data |

Log asli: [log_sebelum_perbaikan.txt](docs/praktikum13/log_sebelum_perbaikan.txt)

### Langkah 2 — Membuat endpoint pagination

`api/artikel-list.php` menerima `q`, `page`, `per_page`, dan `sort`, lalu mengembalikan JSON.

```php
$totalPages = (int) ceil($total / $perPage);
$page = min($page, max(1, $totalPages));
$offset = ($page - 1) * $perPage;
```

Query memakai prepared statement dengan `LIMIT ? OFFSET ?`.

### Langkah 3 — Membuat AJAX di browser

```mermaid
sequenceDiagram
    participant U as Pengguna
    participant J as JavaScript
    participant A as artikel-list.php
    participant D as Database
    U->>J: Ketik kata kunci
    J->>J: Tunggu 350 ms (debounce)
    J->>A: fetch(q, page=1)
    A->>D: COUNT dan SELECT LIMIT/OFFSET
    D-->>A: Hasil
    A-->>J: JSON
    J-->>U: Perbarui tabel dan tombol halaman
```

Data ditampilkan dengan `textContent` (aman dari XSS), dan request lama dibatalkan dengan `AbortController`.

### Langkah 4 — Memperbaiki bug

- Memeriksa tipe dan panjang input di server.
- Menambahkan `class/Csrf.php` untuk semua form POST.
- Menangkap error, mencatatnya di log, dan menampilkan pesan umum.
- Menambahkan pesan sukses dan mempertahankan isian registrasi saat validasi gagal.

### Langkah 5 — Menguji ulang dan mengukur performa

Semua test case dijalankan ulang (termasuk regression test), lalu diaudit dengan Lighthouse.

## Tampilan Aplikasi

### 1. Registrasi
![Form registrasi](docs/praktikum13/gambar/01_registrasi.png)

### 2. Login gagal
![Pesan login gagal](docs/praktikum13/gambar/02_login_gagal.png)

### 3. Dashboard
![Dashboard](docs/praktikum13/gambar/03_dashboard.png)

### 4. Daftar artikel, halaman 1
![Halaman 1](docs/praktikum13/gambar/04_daftar_halaman1.png)

### 5. Halaman berikutnya
![Halaman 2](docs/praktikum13/gambar/05_daftar_halaman2.png)

### 6. Pencarian
![Hasil pencarian](docs/praktikum13/gambar/06_pencarian.png)

### 7. Data tidak ditemukan
![Data tidak ditemukan](docs/praktikum13/gambar/07_tidak_ditemukan.png)

### 8. Validasi form
![Validasi form](docs/praktikum13/gambar/08_validasi.png)

### 9. Berhasil menambah artikel
![Pesan sukses](docs/praktikum13/gambar/09_berhasil_tambah.png)

### 10. Respons JSON API
![Respons JSON](docs/praktikum13/gambar/10_respons_json.png)

### 11. Tampilan HP
<img src="docs/praktikum13/gambar/11_tampilan_hp.png" alt="Tampilan HP" width="320">

## Hasil Pengujian

Diuji otomatis di Ubuntu 24.04, Apache, PHP 8.3, MariaDB, dan Chromium headless.

**26 dari 26 skenario PASS.**

| ID | Fitur | Langkah | Hasil aktual | Status |
|---|---|---|---|---|
| TC-01 | Login valid | Email dan password benar | Diarahkan ke /dashboard/index | PASS |
| TC-02 | Login tidak valid | Password salah | Pesan: Email atau password tidak sesuai. | PASS |
| TC-03 | Akses tanpa sesi | Buka dashboard tanpa login | Diarahkan ke /auth/login | PASS |
| TC-04 | Logout | Logout, Back, lalu reload | Diarahkan ke /auth/login | PASS |
| TC-05 | Validasi form | Judul dan isi hanya spasi | Pesan 'wajib diisi' tampil, jumlah data tetap 201 | PASS |
| TC-06 | Create | Tambah satu data valid | Data tampil di baris teratas | PASS |
| TC-07 | Update | Ubah judul data uji | Judul baru tampil | PASS |
| TC-08 | Delete | Hapus data uji dan konfirmasi | Konfirmasi muncul, data terhapus | PASS |
| TC-09 | API berhasil | GET ?q=PHP&page=1 | HTTP 200, total 25 | PASS |
| TC-10 | API gagal | GET ?q[]=x (input tidak valid) | HTTP 400: Kata kunci tidak valid (maksimal 100 karakter). | PASS |
| AJ-01 | Halaman pertama | Buka daftar | 10 data, Halaman 1 dari 21 | PASS |
| AJ-02 | Halaman berikutnya | Klik Berikutnya | Data halaman 2 tampil, tanpa reload | PASS |
| AJ-03 | Halaman sebelumnya | Klik Sebelumnya | Data halaman 1 tampil kembali | PASS |
| AJ-04 | Pencarian cocok | Ketik 'Keamanan' | 25 data ditemukan. | PASS |
| AJ-05 | Pencarian tidak cocok | Ketik 'zzzxqv' | Data tidak ditemukan. | PASS |
| AJ-06 | Cari di halaman akhir | Halaman 21 lalu ketik 'PHP' | Halaman 1 dari 3 | PASS |
| AJ-07 | Input kosong | Hapus kata kunci | 201 data ditemukan. | PASS |
| AJ-08 | Request gagal | Request API diputus (simulasi) | Data gagal dimuat. | PASS |
| X-01 | Debounce | Ketik 'testing' cepat | 1 request | PASS |
| X-02 | Halaman di luar rentang | page=9999 | current_page=21 | PASS |
| X-03 | Kata kunci khusus | q=% | total=0 | PASS |
| X-04 | SQL injection | q=' OR 1=1 -- | total=0 | PASS |
| X-05 | Keamanan tampilan | Judul berisi tag HTML | Tag tampil sebagai teks | PASS |
| X-06 | CSRF | POST hapus tanpa token | HTTP 403 | PASS |
| X-07 | Judul terlalu panjang | 300 karakter | Judul maksimal 200 karakter. | PASS |
| X-08 | Hak akses (regresi) | Role user buka admin/kelola | 403 - tidak memiliki hak akses | PASS |

Data lengkap: [hasil_uji.json](docs/praktikum13/hasil_uji.json). Laporan: [Laporan_Praktikum_13.docx](docs/praktikum13/Laporan_Praktikum_13.docx).

Menjalankan ulang (opsional, hanya pada database uji; perintah `mysql` harus ada di PATH):
```bash
pip install playwright
playwright install chromium
python tests/uji.py
```

## Audit Performa

Lighthouse 12.2.1, localhost, 201 artikel.

| Halaman daftar | Sebelum | Sesudah |
|---|---|---|
| Jumlah request | 2 | 4 |
| Ukuran transfer (gzip) | 5.023 B | 6.684 B |
| Elemen DOM | 1.026 | 103 |
| LCP | 0,8 s | 1,2 s |
| Skor Performance | 100 | 100 |

| Jumlah artikel | Halaman lama (HTML, tanpa kompresi) | API 10 data (JSON) |
|---|---|---|
| 201 | 44.888 B | 1.697 B |
| 1.704 | 375.162 B | 1.709 B |

Pagination membuat ukuran data tidak ikut membesar saat artikel bertambah. Pada data sedikit, muatan awal sedikit
lebih lambat karena ada request tambahan untuk JavaScript dan API.

## Evaluasi Usability

Skenario: **U-01** login, **U-02** temukan daftar data, **U-03** tambah data, **U-04** ubah data, **U-05** logout.

_Belum dilakukan. Isi setelah diuji kepada minimal 3 responden._

| Responden | Tugas berhasil | Total waktu (detik) | Komentar |
|---|---|---|---|
| R1 | | | |
| R2 | | | |
| R3 | | | |

## Keterbatasan

- Semua pengguna yang login masih dapat mengubah atau menghapus artikel siapa pun.
- Logout masih memakai GET.
- Pencarian `LIKE %kata%` kurang efisien untuk data yang sangat besar.
