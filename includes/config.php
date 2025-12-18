<?php
// ==============================================
// ⚙️ CONFIG.PHP — Nextally Database Configuration
// ==============================================

// Informasi koneksi database
$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "nextally_2";

// Membuat koneksi database (mysqli)
$db = new mysqli($hostname, $username, $password, $database_name);

// Cek koneksi database
if ($db->connect_error) {
    die("❌ Koneksi ke database gagal: " . $db->connect_error);
}

// Set zona waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

// Pastikan session berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kurangi error notice agar tidak mengganggu tampilan
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

// Optional: karakter encoding database
$db->set_charset("utf8mb4");
?>
