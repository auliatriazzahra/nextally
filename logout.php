<?php
// ================================
// 🚪 LOGOUT PAGE — NEXTALLY
// ================================

// Panggil konfigurasi dan fungsi utama
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login, arahkan ke login (di folder Main)
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Main/login.php");
    exit();
}

// Hapus semua data sesi
session_unset();
session_destroy();

// Hapus cookie sesi jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// Redirect langsung ke login (struktur kamu: /page/Main/login.php)
header("Location: ../Main/login.php");
exit();
?>
