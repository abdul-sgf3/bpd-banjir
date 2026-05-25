<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$berita = $conn->query("SELECT * FROM berita WHERE id = $id")->fetch_assoc();

if (!$berita) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($berita['judul']) ?> - BPBD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f4f8; }
        .container { max-width: 800px; margin: 40px auto; padding: 30px; background: white; border-radius: 20px; }
        .back { display: inline-block; margin-bottom: 20px; color: #e67e22; text-decoration: none; }
        h1 { margin-bottom: 15px; color: #1e3a5f; }
        .meta { color: #666; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #ddd; }
        .content { line-height: 1.8; }
        footer { text-align: center; padding: 20px; background: #1e3a5f; color: white; margin-top: 40px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back">← Kembali ke Beranda</a>
        <h1><?= htmlspecialchars($berita['judul']) ?></h1>
        <div class="meta">
            <?= date('d F Y', strtotime($berita['created_at'])) ?> | Kategori: <?= $berita['kategori'] ?> | Penulis: <?= $berita['penulis'] ?>
        </div>
        <div class="content">
            <?= nl2br(htmlspecialchars($berita['isi'])) ?>
        </div>
    </div>
    <footer>
        <p>&copy; 2026 BPBD Aceh Tenggara - Sistem Pelaporan Banjir</p>
    </footer>
</body>
</html>