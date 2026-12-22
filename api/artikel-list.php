<?php
// API daftar artikel Praktikum 13
ini_set("display_errors", "0");
error_reporting(E_ALL);

// Pengaturan session
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax"
]);

session_start();

// Periksa hak akses admin
$canManage = (
    isset($_SESSION["user"]) &&
    is_array($_SESSION["user"]) &&
    isset($_SESSION["user"]["role"]) &&
    $_SESSION["user"]["role"] === "admin"
);

session_write_close();

// Koneksi database
require_once __DIR__ . "/../class/Database.php";

header("Content-Type: application/json; charset=utf-8");

// Fungsi mengirim JSON
function kirim($status, array $body)
{
    http_response_code($status);

    echo json_encode(
        $body,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

// Hanya menerima GET
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");

    kirim(405, [
        "success" => false,
        "message" => "Metode tidak diizinkan."
    ]);
}

// Pencarian artikel
$keyword = $_GET["q"] ?? "";

if (!is_string($keyword) || mb_strlen($keyword) > 100) {
    kirim(400, [
        "success" => false,
        "message" => "Kata kunci tidak valid."
    ]);
}

$keyword = trim($keyword);

// Pagination
$page = filter_input(
    INPUT_GET,
    "page",
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);

$page = $page ?: 1;

$perPage = filter_input(
    INPUT_GET,
    "per_page",
    FILTER_VALIDATE_INT
);

$perPage = $perPage ?: 10;

if (!in_array($perPage, [5, 10, 20], true)) {
    $perPage = 10;
}

// Pengurutan
$sort = ($_GET["sort"] ?? "") === "terlama"
    ? "ASC"
    : "DESC";

$like = "%" . addcslashes($keyword, "%_\\") . "%";

try {
    $conn = (new Database())->getConnection();

    // Menghitung jumlah artikel
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM artikel
         WHERE judul LIKE ? OR isi LIKE ?"
    );

    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();

    $total = (int) $stmt->get_result()
        ->fetch_assoc()["total"];

    // Menghitung jumlah halaman
    $totalPages = (int) ceil($total / $perPage);

    $page = min($page, max(1, $totalPages));
    $offset = ($page - 1) * $perPage;

    // Mengambil artikel
    $stmt = $conn->prepare(
        "SELECT id, judul, isi, tanggal
         FROM artikel
         WHERE judul LIKE ? OR isi LIKE ?
         ORDER BY tanggal $sort, id $sort
         LIMIT ? OFFSET ?"
    );

    $stmt->bind_param(
        "ssii",
        $like,
        $like,
        $perPage,
        $offset
    );

    $stmt->execute();

    $items = $stmt->get_result()
        ->fetch_all(MYSQLI_ASSOC);

    // Mengirim hasil
    kirim(200, [
        "success" => true,
        "data" => $items,
        "can_manage" => $canManage,
        "pagination" => [
            "current_page" => $page,
            "per_page" => $perPage,
            "total" => $total,
            "total_pages" => $totalPages
        ]
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    kirim(500, [
        "success" => false,
        "message" => "Terjadi kesalahan saat mengambil data."
    ]);
}
