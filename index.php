<?php
// Front controller Lab10Web (Praktikum 10, 11, 13)

// Session harus dimulai paling awal, sebelum ada output HTML.
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax",
]);
session_start();

// Output buffering: modul (login/logout/hapus) memanggil header("Location: ...")
// SETELAH template header di-include. Tanpa buffer, akan muncul "headers already sent".
ob_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
require_once __DIR__ . "/class/Csrf.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist route: path file TIDAK pernah dibentuk langsung dari input URL.
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
];

// Route yang wajib login.
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
];

// Route yang wajib role tertentu (otorisasi di sisi server).
$roleRoutes = [
    "admin/kelola" => "admin",
];

if (isset($routes[$routeKey])) {
    if (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();
    }
    if (isset($roleRoutes[$routeKey])) {
        Auth::requireRole($roleRoutes[$routeKey]);
    }
}

// Semua request POST wajib membawa token CSRF yang cocok.
if ($_SERVER["REQUEST_METHOD"] === "POST" && !Csrf::valid($_POST["csrf"] ?? null)) {
    http_response_code(403);
    exit("403 - Token formulir tidak valid. Muat ulang halaman lalu coba lagi.");
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $e) {
        // Detail hanya masuk log, tidak ditampilkan ke pengguna.
        error_log($e->getMessage());
        http_response_code(500);
        echo '<p class="pesan">Terjadi kesalahan pada server. Silakan coba lagi.</p>';
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
