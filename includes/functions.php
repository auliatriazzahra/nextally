<?php
// ==============================================
// 🧩 FUNCTIONS.PHP — Nextally Core Functions
// ==============================================

require_once __DIR__ . '/config.php';

// =========================
// 🧰 HELPER FUNCTIONS
// =========================

// Escape input untuk menghindari SQL Injection
function safe_escape($value)
{
    global $db;
    return mysqli_real_escape_string($db, trim($value));
}

// Sanitize input agar aman dari HTML dan XSS
function sanitizeInput($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// =========================
// 🔐 AUTHENTICATION SYSTEM
// =========================

// REGISTER USER
function registerUser($nickname, $email, $password)
{
    global $db;

    $nickname = safe_escape($nickname);
    $email    = safe_escape($email);
    $password = safe_escape($password);

    // Cek apakah email sudah digunakan
    $check = $db->query("SELECT id FROM users WHERE `Alamat Email` = '$email' LIMIT 1");
    if ($check && $check->num_rows > 0) {
        return ['status' => false, 'message' => 'Email sudah terdaftar!'];
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Query insert
    $query = "
        INSERT INTO users (`Username`, `Alamat Email`, `Password`, `created_at`)
        VALUES ('$nickname', '$email', '$hashedPassword', NOW())
    ";

    if ($db->query($query)) {
        return ['status' => true, 'message' => 'Registrasi berhasil!'];
    }

    return ['status' => false, 'message' => 'Gagal menyimpan data ke database.'];
}

// LOGIN USER
function loginUser($email, $password)
{
    global $db;

    $email = safe_escape($email);

    $result = $db->query("SELECT * FROM users WHERE `Alamat Email` = '$email' LIMIT 1");

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['Password'])) {

            // Set session login
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['Username'];
            $_SESSION['email']    = $user['Alamat Email'];
            $_SESSION['logged_in'] = true;

            // Catat waktu login untuk auto logout 30 menit
            $_SESSION['last_activity'] = time();

            return ['status' => true, 'message' => 'Login berhasil!'];
        }
    }

    return ['status' => false, 'message' => 'Email atau password salah!'];
}

// =========================
// 🚪 LOGOUT SYSTEM
// =========================
function logoutUser()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Hapus sesi
    $_SESSION = [];
    session_unset();
    session_destroy();

    // Hapus cookie sesi
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // Arahkan ke halaman login pengguna (Main)
    header("Location: ../Main/login.php");
    exit();
}

// =========================
// 🧠 SESSION & LOGIN STATUS
// =========================

// Cek apakah user sedang login
function isLoggedIn()
{
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

// Auto logout setelah idle 30 menit
function checkAutoLogout()
{
    if (!isset($_SESSION['last_activity'])) return;

    $timeout = 30 * 60; // 30 menit

    if (time() - $_SESSION['last_activity'] > $timeout) {
        logoutUser();
    } else {
        $_SESSION['last_activity'] = time(); // reset timer
    }
}

// =========================
// 🔔 FLASH MESSAGE HANDLER
// =========================
function setFlash($key, $message)
{
    $_SESSION['flash'][$key] = $message;
}

function getFlash($key)
{
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}
?>
