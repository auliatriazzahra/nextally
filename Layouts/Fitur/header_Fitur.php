<?php
// =========================================
// 🔐 SESSION PROTECTION
// =========================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../Main/login.php");
    exit;
}

$basePath = "../../";
$currentPage = basename($_SERVER['PHP_SELF']);
$username   = $_SESSION['username'] ?? "Pemain";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nextally — Gaming Connection</title>

    <!-- === CSS FITUR === -->
    <link rel="stylesheet" href="<?= $basePath ?>assets/Fitur/Fitur.css">

    <!-- ICON -->
    <link rel="icon" type="image/png" href="<?= $basePath ?>assets/img/Logo.png">

    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<!-- Default theme class -->
<body class="theme-demon-slayer">

<!-- =========================================
     NAVBAR
========================================= -->
<header class="nav">

    <div class="nav-left">
        <a href="<?= $basePath ?>page/Main/index.php" class="logo">
            <img src="<?= $basePath ?>assets/img/Logo.png" alt="Logo">
            <span class="logo-text">Nextally</span>
        </a>
    </div>

    <nav class="nav-center">
        <a href="cari_pemain.php" class="<?= $currentPage == 'cari_pemain.php' ? 'active' : '' ?>">🎯 Cari Pemain</a>
        <a href="chat.php"        class="<?= $currentPage == 'chat.php' ? 'active' : '' ?>">💬 Chat</a>
        <a href="filter.php"      class="<?= $currentPage == 'filter.php' ? 'active' : '' ?>">⚙️ Filter</a>
        <a href="profile.php"     class="<?= $currentPage == 'profile.php' ? 'active' : '' ?>">👤 Profil</a>
    </nav>

    <div class="nav-right">
        <div id="clock" class="clock">--:--:--</div>
        <div class="username">Halo, <?= htmlspecialchars($username) ?>!</div>
</header>

<!-- =========================================
     PILIHAN KARAKTER TEMA
========================================= -->
<div class="character-select">
    <button onclick="selectCharacter('tanjiro')" class="character-btn tanjiro">🟩 Tanjiro</button>
    <button onclick="selectCharacter('zenitsu')" class="character-btn zenitsu">🟨 Zenitsu</button>
    <button onclick="selectCharacter('giyu')"    class="character-btn giyu">🟦 Giyu</button>
    <button onclick="selectCharacter('rengoku')" class="character-btn rengoku">🔥 Rengoku</button>
    <button onclick="selectCharacter('shinobu')" class="character-btn shinobu">💜 Shinobu</button>
</div>


<!-- =========================================
     JAVASCRIPT (Theme Controller)
========================================= -->
<script src="<?= $basePath ?>assets/Fitur/js_fitur.js"></script>

<script>
// ==================== CLOCK ====================
function updateClock() {
    const t = new Date().toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit", second: "2-digit" });
    document.getElementById("clock").textContent = t;
}

setInterval(updateClock, 1000);
updateClock();
</script>

</body>
</html>
