<?php
// ===============================================
// 🎮 NEXTALLY CHAT — AJAX ENDPOINT FIXED
// ===============================================
// Fitur:
//  ✔ Kirim pesan
//  ✔ Ambil pesan (dengan avatar, badge, level, xp)
//  ✔ TYPING indicator
//  ✔ JSON Only
//  ✔ Clean & Stable
// ===============================================

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

checkAutoLogout();

// Database
global $db;

// Ambil action
$action = $_POST['action'] ?? $_GET['action'] ?? 'fetch';


// ===================================================
// 🚀 1. SEND MESSAGE
// ===================================================
if ($action === 'send') {

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["success" => false, "msg" => "Kamu belum login"]);
        exit;
    }

    $msg = trim($_POST['message'] ?? '');

    if ($msg === "") {
        echo json_encode(["success" => false, "msg" => "Pesan kosong"]);
        exit;
    }

    $uid = $_SESSION['user_id'];

    $stmt = $db->prepare("INSERT INTO chat_messages (sender_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $uid, $msg);
    $ok = $stmt->execute();

    echo json_encode(["success" => $ok]);
    exit;
}



// ===================================================
// 🤖 2. TYPING INDICATOR
// ===================================================
if ($action === "typing") {
    file_put_contents(__DIR__ . "/typing_flag.txt", time());
    echo json_encode(["success" => true]);
    exit;
}



// ===================================================
// 📥 3. FETCH MESSAGES (DEFAULT)
// ===================================================

$q = $db->query("
    SELECT chat_messages.*, 
           users_profile.username,
           users_profile.avatar,
           users_profile.badge,
           users_profile.level,
           users_profile.xp
    FROM chat_messages
    JOIN users_profile ON users_profile.id = chat_messages.sender_id
    ORDER BY created_at ASC
    LIMIT 200
");

$data = [];

while ($row = $q->fetch_assoc()) {

    // Basic XSS fix
    $clean = htmlspecialchars($row['message']);

    // highlight @user
    $clean = preg_replace('/@(\w+)/', '<span class="tag-hl">@$1</span>', $clean);

    // auto-link
    $clean = preg_replace('/(https?:\/\/[^\s]+)/', '<a href="$1" target="_blank">$1</a>', $clean);

    $row['message'] = $clean;
    $row['is_me'] = ($_SESSION['user_id'] == $row['sender_id']);

    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "messages" => $data,
    "typing" => (file_exists(__DIR__ . "/typing_flag.txt") 
                && time() - file_get_contents(__DIR__ . "/typing_flag.txt") < 2)
]);
exit;

?>
