<?php
// =============================================
// TAMBAH BERITA - ADMIN
// =============================================
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $kategori = $_POST['kategori'];
    $penulis = "Admin BPBD";
    
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads_berita/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = $target_dir . time() . "_" . rand(1000, 9999) . "." . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }
    
    $stmt = $conn->prepare("INSERT INTO berita (judul, isi, kategori, gambar, penulis) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $judul, $isi, $kategori, $gambar, $penulis);
    
    if ($stmt->execute()) {
        header("Location: admin.php?success=berita_tambah");
    } else {
        header("Location: admin.php?error=gagal_tambah");
    }
    exit();
}

// Jika bukan POST, redirect ke admin
header("Location: admin.php");
exit();
?>