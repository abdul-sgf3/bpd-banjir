<?php
// ============================================
// FILE: config.php
// ============================================

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'bpbd_banjir';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8");

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk cek login user
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_nama']);
}

// Fungsi untuk cek login admin
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}
?>