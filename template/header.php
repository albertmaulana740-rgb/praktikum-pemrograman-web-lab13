<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab10Web - Praktikum 13</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<header class="site-header">
    <h1>Lab10Web</h1>
    <span>Praktikum 13 - Testing, Debugging, Performa, dan Usability</span>
</header>
<div class="layout">
    <aside class="sidebar">
        <?php include __DIR__ . "/sidebar.php"; ?>
    </aside>
    <main class="content">
<?php if (!empty($_SESSION["flash"])): ?>
    <p class="pesan ok" role="status"><?= htmlspecialchars($_SESSION["flash"], ENT_QUOTES, "UTF-8") ?></p>
    <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>
