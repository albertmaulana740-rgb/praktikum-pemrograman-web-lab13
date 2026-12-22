<?php
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
$artikel = $db->getById("artikel", $id);

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim(is_string($_POST["judul"] ?? null) ? $_POST["judul"] : "");
    $isi = trim(is_string($_POST["isi"] ?? null) ? $_POST["isi"] : "");
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
        $artikel["judul"] = $judul;
        $artikel["isi"] = $isi;
    } elseif (mb_strlen($judul) > 200) {
        $pesan = "Judul maksimal 200 karakter.";
    } elseif (strlen($isi) > 65535) {
        $pesan = "Isi artikel terlalu panjang.";
    } elseif ($db->update("artikel", ["judul" => $judul, "isi" => $isi], $id)) {
        $_SESSION["flash"] = "Artikel berhasil diperbarui.";
        header("Location: " . BASE_URL . "/artikel/index");
        exit;
    } else {
        $pesan = "Gagal memperbarui artikel.";
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan): ?><p class="pesan"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<?php
$form = new Form("", "post", "Perbarui");
$form->addField("judul", "Judul", "text", $artikel["judul"], 'required maxlength="200"')
     ->addField("isi", "Isi", "textarea", $artikel["isi"], "required")
     ->display();
