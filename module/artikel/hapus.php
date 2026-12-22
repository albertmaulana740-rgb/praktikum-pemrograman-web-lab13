<?php
// Hapus data mengubah state -> hanya diterima lewat POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "<h2>405 - Gunakan tombol Hapus pada daftar artikel.</h2>";
    return;
}
$db = new Database();
$db->delete("artikel", (int) ($_POST["id"] ?? 0));
$_SESSION["flash"] = "Artikel berhasil dihapus.";
header("Location: " . BASE_URL . "/artikel/index");
exit;
