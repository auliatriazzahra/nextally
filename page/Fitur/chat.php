<?php
require_once "../../includes/config.php";
require_once "../../includes/functions.php";

// =============================
// 🔐 CEK LOGIN & AUTO LOGOUT
// =============================
checkAutoLogout();
if (!isLoggedIn()) {
    header("Location: ../Main/login.php");
    exit;
}

// =============================
// 🎯 HANDLE API (FETCH / SEND)
// =============================
$action = $_GET['action'] ?? $_POST['action'] ?? null;

if ($action) {
    header('Content-Type: application/json; charset=utf-8');
    global $db;

    // =============================
    // 🚀 SEND MESSAGE
    // =============================
    if ($action === 'send') {

        if (!isLoggedIn()) {
            echo json_encode([
                'status' => false,
                'msg'    => '⚠️ Kamu belum login. Yuk masuk dulu biar bisa gabung obrolan!'
            ]);
            exit;
        }

        $msg = trim($_POST['message'] ?? '');

        if ($msg === '') {
            echo json_encode([
                'status' => false,
                'msg'    => '📝 Pesan kosong? Coba ketik sesuatu dulu ya!'
            ]);
            exit;
        }

        $uid = $_SESSION['user_id'];
        $stmt = $db->prepare("INSERT INTO messages (user_id, message) VALUES (?, ?)");
        $stmt->bind_param("is", $uid, $msg);

        echo json_encode(
            $stmt->execute()
            ? [
                'status' => true,
                'msg'    => '🎉 Pesan berhasil dikirim! Gas lanjutkan obrolan!'
              ]
            : [
                'status' => false,
                'msg'    => '💥 Oops! Ada masalah di server. Coba lagi sesaat lagi!'
              ]
        );
        exit;
    }

    // =============================
    // 📥 FETCH MESSAGE
    // =============================
    if (!isLoggedIn()) {
        echo json_encode([
            'status' => false,
            'msg'    => '⏳ Sesi kamu habis. Silakan login ulang ya!'
        ]);
        exit;
    }

    $query = "
        SELECT m.*, u.nickname AS Username
        FROM messages m 
        JOIN users u ON u.id = m.user_id
        ORDER BY m.created_at ASC 
        LIMIT 300
    ";

    $result = $db->query($query);
    $output = [];

    if ($result) {
        while ($r = $result->fetch_assoc()) {

            // Auto-format basic
            $msg = htmlspecialchars($r['message']);

            // Highlight @tag
            $msg = preg_replace('/@(\w+)/', '<span class=\"tag-highlight\">@$1</span>', $msg);

            // Auto-format URL
            $msg = preg_replace(
                '/(https?:\/\/[^\s]+)/',
                '<a href=\"$1\" target=\"_blank\" class=\"chat-link\">$1</a>',
                $msg
            );

            $output[] = [
                'id'         => (int)$r['id'],
                'user_id'    => (int)$r['user_id'],
                'username'   => $r['Username'],
                'message'    => $msg,
                'created_at' => $r['created_at'],
                'is_me'      => ($r['user_id'] == $_SESSION['user_id'])
            ];
        }
    }

    echo json_encode($output);
    exit;
}
?>

<!-- ============================= -->
<!-- 🌟 HEADER & UI -->
<!-- ============================= -->
<?php include "../../Layouts/Fitur/header_fitur.php"; ?>
<link rel="stylesheet" href="../../assets/fitur/fitur.css">


<div class="container">

    <h1 class="wano-title">
        <span class="chat-header-icon">💬🔥</span>  
        Nextally Chat — Ngobrol, Cari Teman, Mabar!
    </h1>

    <p style="text-align:center; color:#ccc; margin-top:-10px;">
        Suasana gaming? Ada. Esport vibes? Ada. Teman baru? Banyak! 🎮⚡
    </p>

    <!-- Chat List -->
    <div id="chatBox" class="chat-box"></div>

    <!-- Typing Indicator -->
    <div id="typingIndicator" style="display:none; opacity:0.7; margin:5px;">
       <small><i>Seseorang sedang mengetik...</i></small>
    </div>

    <!-- Input -->
    <div class="chat-input-wrapper">
        <input 
            id="chatInput" 
            class="wano-search"
            placeholder="Ketik pesan… kasih vibe gaming kamu ⚡"
            autocomplete="off"
        >
        <button class="btn-wano" onclick="sendChat()">🚀 Kirim</button>
    </div>
</div>


<script src="../../assets/fitur/js_fitur.js"></script>
<?php include "../../Layouts/Fitur/footer_fitur.php"; ?>
