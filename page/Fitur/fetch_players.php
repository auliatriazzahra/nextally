<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// =============================
// 🔐 CEK LOGIN & AUTO LOGOUT
// =============================
checkAutoLogout();
if (!isLoggedIn()) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode([
        "status" => false,
        "message" => "Kamu belum login. Yuk masuk dulu biar bisa lihat daftar pemain! 🔐"
    ], JSON_PRETTY_PRINT);
    exit;
}

// =============================
// 📌 JSON HEADER
// =============================
header('Content-Type: application/json; charset=utf-8');

global $db;
$players = [];

// =============================
// 🎮 FETCH DATA PEMAIN
// =============================
$query = "
    SELECT 
        id, 
        nickname, 
        rank, 
        game,
        avatar
    FROM players
    ORDER BY id DESC
    LIMIT 200
";

$result = $db->query($query);

// =============================
// 🎨 PROSES DATA PEMAIN
// =============================
if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        // ================================
        // 🤖 Normalisasi avatar agar aman
        // ================================
        if (empty($row['avatar']) || $row['avatar'] === "0") {
            $avatarPath = "../../assets/img/Logo.png";  // Avatar default
        } else {
            $avatarPath = "../../" . ltrim($row['avatar'], "/");
        }

        // Data dikemas ulang jadi lebih rapi & enak dipakai
        $players[] = [
            "id"     => (int)$row["id"],
            "name"   => $row["nickname"],
            "rank"   => $row["rank"],
            "game"   => $row["game"],
            "avatar" => $avatarPath
        ];
    }

} else {
    // =============================
    // 🚫 Tidak ada data pemain
    // =============================
    echo json_encode([
        "status" => true,
        "message" => "Belum ada pemain yang tampil nih. Ajak temanmu buat join! 🎮✨",
        "players" => []
    ], JSON_PRETTY_PRINT);
    exit;
}

// =============================
// 📤 RETURN JSON (friendly)
// =============================
echo json_encode([
    "status" => true,
    "message" => "Data pemain berhasil dimuat! 🎉",
    "players" => $players
], JSON_PRETTY_PRINT);
