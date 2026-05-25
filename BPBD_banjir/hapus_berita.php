<?php
// =============================================
// HAPUS BERITA - ADMIN
// =============================================
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data berita untuk hapus file gambar
$berita = $conn->query("SELECT gambar FROM berita WHERE id = $id")->fetch_assoc();
if ($berita && $berita['gambar'] && file_exists($berita['gambar'])) {
    unlink($berita['gambar']);
}

$conn->query("DELETE FROM berita WHERE id = $id");
header("Location: admin.php?success=berita_hapus");
exit();
?>