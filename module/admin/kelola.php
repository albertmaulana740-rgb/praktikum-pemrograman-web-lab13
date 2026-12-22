<?php
// Pemeriksaan role sudah dilakukan router ($roleRoutes). Dipanggil lagi di sini
// sebagai lapis pertahanan kedua (defense in depth).
Auth::requireRole("admin");

$db = new Database();
$users = $db->getAllUsers();
?>
<h2>Kelola Pengguna (Admin)</h2>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u["id"] ?></td>
        <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <?php endforeach; ?>
</table>
