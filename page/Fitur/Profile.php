<?php
require_once "../../includes/config.php";
require_once "../../includes/functions.php";

// =============================
// 🔐 SECURITY
// =============================
checkAutoLogout();
if (!isLoggedIn()) {
    header("Location: ../Main/login.php");
    exit;
}

global $db;

// =============================
// 🎮 LOAD USER DATA
// =============================
$uid = intval($_SESSION['user_id']);

$res = $db->query("
    SELECT id, Username, `Alamat Email`, created_at 
    FROM users
    WHERE id = {$uid}
    LIMIT 1
");

$user = $res ? $res->fetch_assoc() : null;

// Avatar default (bisa di-upgrade ke avatar AI soon)
$avatar = "../../assets/img/Logo.png";
?>

<?php include "../../Layouts/Fitur/header_fitur.php"; ?>
<link rel="stylesheet" href="<?= $basePath ?>assets/Fitur/fitur.css">


<div class="container">

    <h1 class="wano-title neon-title">
        👤 Player Profile  
        <span class="subtitle">
            Tempat identitas gaming-mu bernafas dan bersinar. Keep leveling up! ⚡🔥
        </span>
    </h1>

    <div class="profile-container fade-in">

        <!-- Avatar -->
        <img src="<?= $avatar ?>" class="profile-avatar" alt="Avatar">

        <div class="profile-info">

            <h2 class="profile-name">
                <?= htmlspecialchars($user['Username'] ?? $_SESSION['username']); ?>
            </h2>

            <p class="profile-detail">
                📧 Email:  
                <span style="color:#fff;">
                    <?= htmlspecialchars($user['Alamat Email'] ?? ($_SESSION['email'] ?? '-')); ?>
                </span>
            </p>

            <p class="profile-detail">
                🗓️ Bergabung Sejak:  
                <span style="color:#fff;">
                    <?= htmlspecialchars($user['created_at'] ?? '-'); ?>
                </span>
            </p>

            <!-- Divider -->
            <div class="profile-line"></div>

            <!-- Actions -->
            <div class="profile-actions">
                <button class="action-btn btn-edit" onclick="alert('Fitur edit profil sedang dibuat... gas bentar lagi yaaa! 💫🔥');">
                    ✏️ Edit Profil
                </button>

                <a href="<?= $basePath ?>page/Main/logout.php">
                    <button class="action-btn btn-logout">🚪 Keluar</button>
                </a>
            </div>
        </div>
    </div>

</div>

<script src="<?= $basePath ?>assets/Fitur/js_fitur.js"></script>
<?php include "../../Layouts/Fitur/footer_fitur.php"; ?>
