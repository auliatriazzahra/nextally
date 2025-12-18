<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);

$path = dirname($_SERVER['PHP_SELF']);
if (preg_match('#/page/(Main|Pages)#', $path)) {
    $basePath = '../..';
} elseif (preg_match('#/Layouts/(Main|Page)#', $path)) {
    $basePath = '..';
} else {
    $basePath = '.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Nextally</title>

    <!-- CSS Utama -->
    <link rel="stylesheet" href="<?= $basePath ?>/assets/css/style.css" />

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= $basePath ?>/assets/img/Logo.png">
</head>

<body>

<header class="header" id="header">
    <div class="nav container">

        <!-- LEFT: Logo -->
        <div class="nav-left">
            <a href="<?= $basePath ?>/page/Main/index.php" class="logo">
                <img src="<?= $basePath ?>/assets/img/Logo.png" alt="Logo Nextally" />
                <span>Nextally</span>
            </a>
        </div>

        <!-- CENTER MENU -->
        <nav class="nav-menu" id="navMenu">
            <a href="<?= $basePath ?>/page/Main/index.php" class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= $basePath ?>/page/Main/about.php" class="<?= $currentPage == 'about.php' ? 'active' : '' ?>">Tentang</a>
            <a href="<?= $basePath ?>/page/Main/services.php" class="<?= $currentPage == 'services.php' ? 'active' : '' ?>">Layanan</a>
            <a href="<?= $basePath ?>/page/Main/contact.php" class="<?= $currentPage == 'contact.php' ? 'active' : '' ?>">Kontak</a>
        </nav>

        <!-- RIGHT -->
        <div class="nav-right">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= $basePath ?>/page/Pages/Profile.php" class="<?= $currentPage == 'Profile.php' ? 'active' : '' ?>">Profil</a>
                <a href="<?= $basePath ?>/page/logout.php" class="btn outline">Keluar</a>
            <?php else: ?>
                <a href="<?= $basePath ?>/page/Main/login.php" class="btn outline <?= $currentPage == 'login.php' ? 'active' : '' ?>">Login</a>
                <a href="<?= $basePath ?>/page/Main/register.php" class="btn primary <?= $currentPage == 'register.php' ? 'active' : '' ?>">Daftar</a>
            <?php endif; ?>

            <!-- CLOCK -->
            <div class="nav-clock" id="navClock">--:--</div>

            <!-- THEME TOGGLE -->
            <button class="theme-toggle" id="themeToggle" aria-label="Ubah Tema">
                <span class="sun-icon">❄️</span>
                <span class="moon-icon">🔥</span>
            </button>

            <!-- Mobile Menu -->
            <button class="nav-toggle" id="navToggle" aria-label="Menu Mobile">
                <span></span><span></span><span></span>
            </button>
        </div>

    </div>
</header>
