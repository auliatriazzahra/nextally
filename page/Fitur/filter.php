<?php
require_once "../../includes/config.php";
require_once "../../includes/functions.php";

// =============================
// 🔐 SECURITY CHECK
// =============================
checkAutoLogout();
if (!isLoggedIn()) {
    header("Location: ../Main/login.php");
    exit;
}

global $db;

// =============================
// 🧽 HELPER: NORMALIZER
// =============================
function normalizeAvatar($path) {
    if (empty($path) || $path === "0" || $path === "TIDAK ADA") {
        return "../../assets/img/Logo.png";
    }
    return "../../" . ltrim($path, "/");
}

function normalizeValue($value, $fallback = "TIDAK ADA") {
    return empty($value) ? $fallback : $value;
}

// =============================
// 🎮 LOAD PLAYER DATA — SUPER UPGRADE
// =============================

$players = [];

$query = "
    SELECT 
        p.id,
        p.name,
        p.role,
        p.rank,
        p.avatar,
        p.status_online,
        p.created_at,

        -- 🔥 Ambil avatar AI terbaru
        (SELECT imge_path 
         FROM avatar_ai_generated 
         WHERE player_id = p.id
         ORDER BY created_at DESC LIMIT 1) AS avatar_ai,

        -- ⭐ Rating rata-rata
        (SELECT AVG(rating) 
         FROM player_ratings 
         WHERE rated_id = p.id) AS rating_avg,

        -- 📊 Stats terbaru
        (SELECT matches 
            FROM player_stats_history 
            WHERE player_id = p.id 
            ORDER BY created_at DESC LIMIT 1) AS matches_latest,

        (SELECT winrate 
            FROM player_stats_history 
            WHERE player_id = p.id 
            ORDER BY created_at DESC LIMIT 1) AS winrate_latest,

        (SELECT damage 
            FROM player_stats_history 
            WHERE player_id = p.id 
            ORDER BY created_at DESC LIMIT 1) AS dmg_latest,

        (SELECT survivability 
            FROM player_stats_history 
            WHERE player_id = p.id 
            ORDER BY created_at DESC LIMIT 1) AS surv_latest

    FROM players p
    ORDER BY p.created_at DESC
    LIMIT 200
";

$stmt = $db->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {

    // Avatar AI lebih diprioritaskan
    if (!empty($row['avatar_ai'])) {
        $row['avatar'] = normalizeAvatar($row['avatar_ai']);
    } else {
        $row['avatar'] = normalizeAvatar($row['avatar']);
    }

    // Normalisasi basic value
    $row['role'] = normalizeValue($row['role']);
    $row['rank'] = normalizeValue($row['rank']);

    // Normalize stats
    $row['matches_latest'] = $row['matches_latest'] ?? 0;
    $row['winrate_latest'] = $row['winrate_latest'] ?? 0;
    $row['dmg_latest'] = $row['dmg_latest'] ?? 0;
    $row['surv_latest'] = $row['surv_latest'] ?? 0;

    // Normalize rating
    $row['rating_avg'] = $row['rating_avg'] ? number_format($row['rating_avg'], 1) : "0.0";

    // Normalize online status
    $row['status_online'] = ($row['status_online'] == 1) ? "Online" : "Offline";

    $players[] = $row;
}
?>

<?php include "../../Layouts/Fitur/header_fitur.php"; ?>
<link rel="stylesheet" href="<?= $basePath ?>assets/Fitur/fitur.css">

<div class="container animated-fade">

    <h1 class="wano-title neon-title">
        🎯 Matchmaking Center  
        <span class="subtitle">
            Temukan player satu frekuensi, partner push rank, atau duo chaos tapi kompak! ⚡🔥
        </span>
    </h1>

    <!-- FILTER CONTROL -->
    <div class="filter-bar fun-filter esports-filter">
        <select id="rankFilter" class="wano-search filter-select" onchange="applyFilter()">
            <option value="all">🌐 Semua Rank</option>
            <option value="S">👑 Rank S</option>
            <option value="A">⚔️ Rank A</option>
            <option value="B">🎯 Rank B</option>
            <option value="TIDAK ADA">🚫 Tidak Ada Rank</option>
        </select>

        <select id="roleFilter" class="wano-search filter-select" onchange="applyFilter()">
            <option value="all">🎭 Semua Role</option>
            <option value="fighter">🗡️ Fighter</option>
            <option value="swordsman">⚔️ Swordsman</option>
            <option value="support">💫 Support</option>
            <option value="TIDAK ADA">🚫 Tidak Ada Role</option>
        </select>
    </div>

    <!-- PLAYER GRID -->
    <div id="playerGrid" class="player-grid esports-grid">

        <?php if (count($players) === 0): ?>
            <p class="empty-text pulse-text">
                Belum ada challenger muncul…  
                <br>Yuk ramein squad biar lobby nggak sepi! 🚀🔥
            </p>
        <?php endif; ?>

        <?php foreach ($players as $p): ?>
            <div class="wano-card player-item fade-in esports-card hover-boost"
                data-rank="<?= htmlspecialchars($p['rank']) ?>"
                data-role="<?= htmlspecialchars($p['role']) ?>"
                onclick="showPlayerDetails(
                    '<?= htmlspecialchars($p['name']) ?>',
                    '<?= htmlspecialchars($p['role']) ?>',
                    '<?= htmlspecialchars($p['rank']) ?>',
                    `⭐ Rating: <?= $p['rating_avg'] ?>  
Matches: <?= $p['matches_latest'] ?>  
Winrate: <?= $p['winrate_latest'] ?>%  
Damage: <?= $p['dmg_latest'] ?>  
Survivability: <?= $p['surv_latest'] ?>  
Status: <?= $p['status_online'] ?>`
                )">

                <img src="<?= htmlspecialchars($p['avatar']) ?>" class="player-avatar glow-avatar" alt="Avatar">

                <div class="player-info">
                    <h2 class="player-name"><?= htmlspecialchars($p['name']) ?></h2>

                    <p class="player-meta">
                        <?= htmlspecialchars(ucfirst($p['role'])) ?>
                        <span class="rank-tag neon-rank">• Rank <?= htmlspecialchars($p['rank']) ?></span>
                    </p>

                    <p class="player-rating">⭐ <?= $p['rating_avg'] ?></p>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

</div>

<!-- POPUP OVERLAY -->
<div id="wanoPopupOverlay" class="wano-popup-overlay" style="display:none;">
    <div class="wano-popup scale-in esports-popup card-pop">
        <h3 id="popupTitle" class="popup-title neon-title-sm"></h3>
        <p id="popupContent" class="popup-content"></p>

        <button class="btn-wano esports-btn" onclick="hidePopup()" style="margin-top:12px;">
            🚀 Tutup
        </button>
    </div>
</div>

<script src="<?= $basePath ?>assets/Fitur/js_fitur.js"></script>
<?php include "../../Layouts/Fitur/footer_fitur.php"; ?>
