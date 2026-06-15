<?php
require_once __DIR__ . '/functions.php';
$page_title = $page_title ?? 'Bitfolio';
$flash = get_flash();
?>
<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | Bitfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top bitfolio-navbar py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= e(url('index.php')) ?>">
            <img class="brand-logo" src="<?= e(url('assets/img/bitfolio-mark.svg')) ?>" alt="Bitfolio logo">
            <span class="brand-word">Bit<span>folio</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php')) ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= e(url('pages/games.php')) ?>">Daftar Game</a></li>
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= e(url('pages/game_create.php')) ?>">Tambah Game</a></li>
                    <?php endif; ?>
                    <li class="nav-item account-separator d-none d-lg-block"></li>
                    <li class="nav-item">
                        <span class="user-pill"><span><?= e(current_user_role()) ?></span> <strong><?= e(current_username()) ?></strong></span>
                    </li>
                    <li class="nav-item"><a class="nav-logout" href="<?= e(url('pages/logout.php')) ?>">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('pages/login.php')) ?>">Login</a></li>
                    <li class="nav-item"><a class="nav-link nav-cta" href="<?= e(url('pages/register.php')) ?>">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main>
    <?php if ($flash): ?>
        <div class="container mt-4">
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>
