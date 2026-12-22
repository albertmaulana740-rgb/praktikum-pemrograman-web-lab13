<?php
// Konfigurasi aplikasi Lab10Web (Praktikum 10 + 11)
// Sesuaikan dengan lingkungan XAMPP/Laragon Anda.

define("DB_HOST", getenv("DB_HOST") ?: "localhost");
define("DB_USER", getenv("DB_USER") ?: "root");
define("DB_PASS", getenv("DB_PASS") ?: "");
define("DB_NAME", getenv("DB_NAME") ?: "lab10web");

// Nama folder project di htdocs. Ubah jika folder Anda berbeda
// (mis. "/lab10_php_oop"). Gunakan "" jika memakai virtual host / root domain.
define("BASE_URL", getenv("BASE_URL") !== false ? getenv("BASE_URL") : "/Lab13Web");

// Detail error hanya ditampilkan jika APP_DEBUG=1 (khusus pengembangan).
ini_set("display_errors", "1");
ini_set("log_errors", "1");
error_reporting(E_ALL);
