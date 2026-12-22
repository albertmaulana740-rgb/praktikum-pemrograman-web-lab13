<?php
$user = Auth::user();

$role = "";
if (is_array($user)) {
    $role = strtolower(trim($user["role"] ?? ""));
}

$isAdmin = ($role === "admin");
?>

<h2>Daftar Artikel</h2>


<!-- TOMBOL TAMBAH ARTIKEL KHUSUS ADMIN -->
<?php if ($isAdmin): ?>
    <p>
        <a href="<?= BASE_URL ?>/artikel/tambah">
            + Tambah Artikel
        </a>
    </p>
<?php endif; ?>

<div class="toolbar">
    <div class="grow">
        <label for="keyword">Cari artikel</label>
        <input
            type="search"
            id="keyword"
            maxlength="100"
            autocomplete="off"
            placeholder="Ketik judul atau isi artikel..."
        >
    </div>

    <div>
        <label for="per-page">Per halaman</label>
        <select id="per-page">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="20">20</option>
        </select>
    </div>

    <div>
        <label for="sort">Urutkan</label>
        <select id="sort">
            <option value="terbaru">Terbaru</option>
            <option value="terlama">Terlama</option>
        </select>
    </div>
</div>

<p id="status" aria-live="polite"></p>

<div
    id="article-list"
    class="table-wrap"
    data-base="<?= BASE_URL ?>"
    data-csrf="<?= Auth::check() ? Csrf::token() : "" ?>"
></div>

<nav id="pagination" aria-label="Navigasi halaman"></nav>

<noscript>
    <p class="pesan">
        Aktifkan JavaScript untuk melihat daftar artikel.
    </p>
</noscript>

<script src="<?= BASE_URL ?>/assets/js/artikel-list.js" defer></script>
