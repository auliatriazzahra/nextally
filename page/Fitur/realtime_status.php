<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// =============================
// 🔐 CEK LOGIN
// =============================
checkAutoLogout();
if (!isLoggedIn()) {
    header('Content-Type: application/json; charset=utf-8');
    header('HTTP/1.1 401 Unauthorized');

    echo json_encode([
        "success" => false,
        "message" => "Oops! Kamu harus login dulu untuk melihat status pemain 😊"
    ]);
    exit;
}

// =============================
// 📌 JSON HEADER
// =============================
header('Content-Type: application/json; charset=utf-8');

global $db;
$statuses = [];
$timeout = 120; // ⏱ batas online 2 menit

// ============================================================
// 1️⃣ PRIORITAS: Tabel users_online (Versi B)
//    Lebih akurat & real-time karena memakai heartbeat pemain
// ============================================================

$useUsersOnline = false;
$checkTable = $db->query("SHOW TABLES LIKE 'users_online'");

if ($checkTable && $checkTable->num_rows > 0) {

    $onlineQuery = $db->query("SELECT nickname, last_active FROM users_online");

    if ($onlineQuery && $onlineQuery->num_rows > 0) {

        $useUsersOnline = true;

        while ($row = $onlineQuery->fetch_assoc()) {

            $name = strtolower($row["nickname"]);
            $lastActive = strtotime($row["last_active"]);
            $now = time();

            $statuses[$name] = (($now - $lastActive) <= $timeout)
                ? "Online 🟢"
                : "Offline ⚪";
        }
    }
}

// ============================================================
// 2️⃣ FALLBACK: Jika users_online kosong → pakai players (Versi A)
// ============================================================

if (!$useUsersOnline) {

    $playerQuery = $db->query("SELECT nickname, last_active FROM players LIMIT 200");

    if ($playerQuery) {

        while ($row = $playerQuery->fetch_assoc()) {

            $name = strtolower($row["nickname"]);

            // kalau tidak ada last_active langsung offline
            if (!$row["last_active"]) {
                $statuses[$name] = "Offline ⚪";
                continue;
            }

            $lastActive = strtotime($row["last_active"]);
            $now = time();

            $statuses[$name] = (($now - $lastActive) <= $timeout)
                ? "Online 🟢"
                : "Offline ⚪";
        }
    }
}

// =============================    
// 📤 KIRIM JSON (lebih ramah)
// =============================
echo json_encode([
    "success" => true,
    "updated_at" => date("Y-m-d H:i:s"),
    "data" => $statuses
]);
