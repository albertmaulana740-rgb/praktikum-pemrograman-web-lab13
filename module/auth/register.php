<?php
$pesan = "";
$sukses = false;
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim(is_string($_POST["nama"] ?? null) ? $_POST["nama"] : "");
    $email = trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : "");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $konfirmasi = is_string($_POST["konfirmasi"] ?? null) ? $_POST["konfirmasi"] : "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (mb_strlen($nama) > 100 || mb_strlen($email) > 150) {
        $pesan = "Nama maksimal 100 dan email maksimal 150 karakter.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                // Role TIDAK diambil dari form; registerUser() selalu memakai 'user'.
                $sukses = $db->registerUser($nama, $email, $hash);
                $pesan = $sukses
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
<p class="pesan<?= $sukses ? " ok" : "" ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post">
    <?= Csrf::field() ?>
    <label for="nama">Nama</label>
    <input id="nama" type="text" name="nama" maxlength="100" value="<?= htmlspecialchars($sukses ? "" : $nama, ENT_QUOTES, "UTF-8") ?>" required>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" maxlength="150" value="<?= htmlspecialchars($sukses ? "" : $email, ENT_QUOTES, "UTF-8") ?>" required>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" minlength="8" required>
    <label for="konfirmasi">Konfirmasi Password</label>
    <input id="konfirmasi" type="password" name="konfirmasi" minlength="8" required>
    <button type="submit">Daftar</button>
</form>
<p><a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a></p>
