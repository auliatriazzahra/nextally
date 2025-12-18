<?php
require_once "../../includes/config.php";
require_once "../../includes/functions.php";

// =====================================================
// 🔐 LOGIN CHECK
// =====================================================
checkAutoLogout();
if (!isLoggedIn()) {
    header("Location: ../Main/login.php");
    exit;
}

global $db;

// =====================================================
// 🎮 DATA PLAYER (ambil dari DB)
// =====================================================
$players = [];
$sql = "SELECT id, nickname, rank, game FROM players ORDER BY id DESC LIMIT 200";
$res = $db->query($sql);

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $row["avatar"] = "../../assets/img.png";         // default avatar
        $row["status"] = (rand(0, 1) ? "Online" : "Offline"); // simulasi status
        $players[] = $row;
    }
}

// =====================================================
// 🎮 DAFTAR GAME + LOGO + SINGKATAN (pastikan file logo ada)
// =====================================================
$games = [
    "Mobile Legends"     => ["mlbb.png", "Mobile Legends"],
    "PUBG Mobile"        => ["pubg.png", "PUBG"],
    "Valorant"           => ["valorant.png", "Valorant"],
    "Free Fire"          => ["freefire.png", "Free Fire"],

    "Apex Legends"       => ["apex.png", "APEX"],
    "Fortnite"           => ["fortnite.png", "Fortnite"],
    "COD Mobile"         => ["codm.png", "COD Mobile"],
    "Dragon Raja"        => ["dragonraja.png", "Dragon Raja"],

    "Arena of Valor"     => ["aov.png", "Arena of Valor"],
    "DOTA 2"             => ["dota2.png", "DOTA 2"],
    "CS2"                => ["cs2.png", "CS2"],
    "FC26"               => ["fc26.png", "FC26"],

    "eFootball"          => ["efootball.png", "eFootball"],
    "Clash of Clans"     => ["coc.png", "Clash of Clans"],
    "League of Legends"  => ["lol.png", "League of Legends"],
    "Overwatch 2"        => ["overwatch2.png", "Overwatch 2"],

    "Rainbow Six Siege"  => ["r6s.png", "Rainbow Six Siege"],
    "TFT"                => ["tft.png", "TFT"],
    "Warcraft Rumble"    => ["rumble.png", "Warcraft Rumble"],
    "COD Warzone"        => ["warzone.png", "Warzone"],
];

// include header (header_fitur.php should include CSS/JS base)
include "../../Layouts/Fitur/header_fitur.php";
?>

<div class="fitur-container">

    <!-- HERO -->
    <section class="hero-banner">
        <div class="hero-content">
            <h1 class="hero-title">🔥 Temukan Rekan Mabar <span class="gradient-text">Terhebatmu!</span></h1>
            <p class="hero-subtitle">Temukan partner, bentuk squad, push ranked — semua di satu tempat.</p>
            <a href="#playerGrid" class="hero-btn">Mulai Jelajah 👇</a>
        </div>
        <div class="hero-image-box">
            <img src="../../assets/img/logo.png" class="hero-img" alt="Esport Team">
        </div>
    </section>

    <!-- SEARCH -->
    <div class="controls-row">
        <input id="playerSearch" class="fitur-search" placeholder="Cari nama pemain atau game... 🔎">
        <div class="controls-right">
            <select id="sortSelect" class="sort-select" onchange="sortPlayers()">
                <option value="default">— Urutkan —</option>
                <option value="name">Nama (A–Z)</option>
                <option value="rank">Rank (Tinggi → Rendah)</option>
            </select>
        </div>
    </div>

    <!-- FILTER GAME (grid 5×4 desktop / 4×5 tablet / 2×10 mobile) -->
    <h3 class="filter-title">🎮 Pilih Game Favorit</h3>
    <div class="quick-filter" id="gameFilterGrid">
        <button class="filter-btn" onclick="filterQuick('all')">
            <span class="filter-label">🌐 Semua</span>
        </button>

        <?php foreach ($games as $gName => $gData):
            $gImg = $gData[0];
            $abbr = $gData[1];
        ?>
        <button class="filter-btn" onclick="filterQuick('<?= htmlspecialchars($gName, ENT_QUOTES) ?>')"
                title="<?= htmlspecialchars($gName, ENT_QUOTES) ?>">
            <img src="../../assets/img/game-logo/<?= $gImg ?>" alt="<?= $abbr ?>" class="game-logo-small">
            <span class="filter-label"><?= $abbr ?></span>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- PLAYER GRID -->
    <div id="playerGrid" class="player-grid" aria-live="polite">
        <?php foreach ($players as $p):
            $gameKey = $p['game'];
            $gameLogo = "../../assets/img/game-logo/" . ($games[$gameKey][0] ?? "default.png");
            $gameAbbr = $games[$gameKey][1] ?? $gameKey;
        ?>
        <div class="player-card card-hover"
             data-name="<?= strtolower(htmlspecialchars($p['nickname'], ENT_QUOTES)) ?>"
             data-role="<?= htmlspecialchars($p['game'], ENT_QUOTES) ?>"
             data-rank="<?= htmlspecialchars($p['rank'], ENT_QUOTES) ?>">

            <div class="player-status <?= $p['status'] === 'Online' ? 'online' : 'offline' ?>">
                <?= $p['status'] ?>
            </div>

            <div class="player-avatar-wrapper">
                <img src="<?= htmlspecialchars($p['avatar'], ENT_QUOTES) ?>" class="player-avatar" alt="Avatar">
            </div>

            <div class="player-info">
                <h3 class="player-name"><?= htmlspecialchars($p['nickname'], ENT_QUOTES) ?></h3>

                <div class="player-badges">
                    <span class="badge-game">
                        <img src="<?= $gameLogo ?>" class="game-logo-small" alt="<?= htmlspecialchars($gameAbbr) ?>">
                        <strong><?= $gameAbbr ?></strong>
                    </span>
                    <span class="badge-rank">🏅 <?= htmlspecialchars($p['rank'], ENT_QUOTES) ?></span>
                </div>

                <div class="player-stat-bar">
                    <div class="stat-fill" style="width: <?= rand(45, 90) ?>%"></div>
                </div>

                <div class="player-actions">
                    <button class="btn-view" onclick="showPopup('<?= htmlspecialchars($p['nickname'], ENT_QUOTES) ?>','Game: <?= htmlspecialchars($p['game'], ENT_QUOTES) ?><br>Rank: <?= htmlspecialchars($p['rank'], ENT_QUOTES) ?>')">Detail 🔍</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>

<!-- POPUP -->
<div id="popupOverlay" class="popup-overlay" aria-hidden="true">
    <div class="popup-box">
        <button class="popup-close" onclick="hidePopup()">✕</button>
        <h3 id="popupName"></h3>
        <div id="popupDetail"></div>
    </div>
</div>

<?php include "../../Layouts/Fitur/footer_fitur.php"; ?>
