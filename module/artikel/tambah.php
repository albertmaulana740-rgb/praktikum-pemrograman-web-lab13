<?php
// Hanya admin yang boleh mengakses halaman ini
Auth::requireAdmin();

$pesan = "";
$judul = "";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim(
        is_string($_POST["judul"] ?? null)
            ? $_POST["judul"]
            : ""
    );

    $isi = trim(
        is_string($_POST["isi"] ?? null)
            ? $_POST["isi"]
            : ""
    );

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";

    } elseif (mb_strlen($judul) > 200) {
        $pesan = "Judul maksimal 200 karakter.";

    } elseif (strlen($isi) > 65535) {
        $pesan = "Isi artikel terlalu panjang.";

    } else {
        try {
            $db = new Database();

            $ok = $db->insert("artikel", [
                "judul" => $judul,
                "isi" => $isi,
                "tanggal" => date("Y-m-d H:i:s")
            ]);

            if ($ok) {
                $_SESSION["flash"] = "Artikel berhasil ditambahkan.";

                header("Location: " . BASE_URL . "/artikel/index");
                exit;
            }

            $pesan = "Gagal menyimpan artikel.";

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    }
}
?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p class="pesan">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
    </p>
<?php endif; ?>

<?php
$form = new Form("", "post", "Simpan");

$form->addField(
    "judul",
    "Judul",
    "text",
    $judul,
    'required maxlength="200"'
);

$form->addField(
    "isi",
    "Isi",
    "textarea",
    $isi,
    "required"
);

$form->display();
?>
