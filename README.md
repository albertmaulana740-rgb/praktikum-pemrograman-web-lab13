Praktikum 13 — Testing, Debugging, Performance, dan Usability
Aplikasi pengelolaan artikel berbasis PHP dan MariaDB/MySQL untuk Praktikum Pemrograman Web.
Identitas
- Nama: Albert Maulana
- NIM: 312510162
- Program Studi: Teknik Informatika
- Kelas: I251B
- Institusi: Universitas Pelita Bangsa
Deskripsi
Project ini digunakan untuk menguji fitur pengelolaan artikel, API daftar artikel, pagination, pencarian, pengurutan, autentikasi, dan pembatasan hak akses berdasarkan role.
Teknologi dan lingkungan
- PHP
- MariaDB/MySQL
- XAMPP
- JavaScript
- HTML/CSS
Menjalankan project secara lokal
1. Pasang dan jalankan Apache serta MySQL melalui XAMPP.
2. Letakkan folder project di C:\xampp\htdocs\lab13web.
3. Buat atau siapkan database lab10web dan tabel yang dibutuhkan oleh project.
4. Sesuaikan konfigurasi database lokal pada file konfigurasi.
5. Buka http://localhost/Lab13Web/ melalui browser.
Catatan: Struktur database dan isi konfigurasi harus mengikuti file SQL serta konfigurasi yang digunakan pada project. Jangan unggah password database, file .env, API key, atau secret key ke repository publik.

Struktur file penting
lab13web/
├── api/
│   └── artikel-list.php
├── assets/
│   └── js/
│       └── artikel-list.js
├── class/
│   └── Auth.php
├── docs/
│   └── hasil_pengujian.txt
├── module/
│   └── artikel/
│       ├── index.php
│       └── tambah.php
├── template/
│   └── sidebar.php
├── .gitignore
└── config.php
Struktur di atas menampilkan file utama yang digunakan/dibahas selama praktikum. File lain yang ada pada project tetap perlu disertakan sesuai kebutuhan aplikasi.
Fitur yang diuji
- API daftar artikel.
- Pagination dengan 10 dan 20 data per halaman.
- Pencarian artikel berdasarkan kata kunci.
- Pengurutan artikel dari terlama dan terbaru.
- Pembatasan menu berdasarkan role.
- Proteksi URL halaman tambah artikel pada sisi server.
- Pemeriksaan usability alur utama.
Ringkasan hasil pengujian
Skenario	Hasil	Status
API daftar artikel	HTTP 200 dan respons berhasil	Berhasil
Data artikel	207 artikel pada pemeriksaan terakhir	Berhasil
Pagination 10	207 data, 21 halaman	Berhasil
Pagination 20	207 data, 11 halaman	Berhasil
Pencarian PHP	25 hasil, 3 halaman saat 10 data/halaman	Berhasil
Pencarian tanpa hasil	AlbertXYZ999 menghasilkan 0 data	Berhasil
Urut terlama	Artikel lebih lama tampil lebih dahulu	Berhasil
Urut terbaru	Artikel terbaru tampil lebih dahulu	Berhasil
Role User	Menu tambah tidak tampil; URL langsung ditolak dengan HTTP 403	Berhasil
Usability	Alur fitur utama dapat digunakan	Berhasil
Catatan performa
- API dasar: 42,51 ms.
- Pencarian kata PHP: 51,26 ms.
Angka tersebut merupakan hasil pengamatan pada sesi pengujian lokal dan dapat berubah sesuai kondisi perangkat serta server. Waktu respons untuk skenario lain tidak dicatat secara terpisah.
Keamanan sebelum publikasi GitHub
- Jangan commit file .env yang berisi kredensial.
- Jangan memasukkan password database, API key, atau secret key.
- Pastikan display_errors dinonaktifkan untuk konfigurasi publik/produksi.
- Periksa kembali file konfigurasi dan riwayat commit sebelum repository dibuat publik.
- .gitignore membantu mengabaikan file tertentu, tetapi tidak menghapus rahasia yang sudah pernah di-commit.
