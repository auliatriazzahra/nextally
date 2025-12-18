<?php
// ================================
// 🚪 LOGOUT PAGE — NEXTALLY
// ================================

// Pastikan session aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hapus semua data session
$_SESSION = [];
session_unset();
session_destroy();

// Hapus cookie session (opsional tapi aman)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Cegah cache agar halaman setelah logout tidak bisa di-back
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Redirect ke login (foldernya sama)
header("Location: login.php");
exit();
?>
