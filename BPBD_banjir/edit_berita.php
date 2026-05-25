<?php
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$berita = $conn->query("SELECT * FROM berita WHERE id = $id")->fetch_assoc();

if (!$berita) {
    header("Location: admin.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $kategori = $_POST['kategori'];
    
    $gambar = $berita['gambar'];
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads_berita/";
        $gambar = $target_dir . time() . "_" . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }
    
    $stmt = $conn->prepare("UPDATE berita SET judul=?, isi=?, kategori=?, gambar=? WHERE id=?");
    $stmt->bind_param("ssssi", $judul, $isi, $kategori, $gambar, $id);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Berita</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f4f8; padding: 40px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 20px; }
        input, textarea, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px; }
        button { background: #e67e22; color: white; padding: 12px 24px; border: none; border-radius: 10px; cursor: pointer; }
        h2 { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Berita</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="judul" value="<?= htmlspecialchars($berita['judul']) ?>" required>
            <select name="kategori">
                <option <?= $berita['kategori']=='Berita'?'selected':'' ?>>Berita</option>
                <option <?= $berita['kategori']=='Cuaca Ekstrem'?'selected':'' ?>>Cuaca Ekstrem</option>
                <option <?= $berita['kategori']=='Kegiatan'?'selected':'' ?>>Kegiatan</option>
                <option <?= $berita['kategori']=='Himbauan'?'selected':'' ?>>Himbauan</option>
            </select>
            <textarea name="isi" rows="8" required><?= htmlspecialchars($berita['isi']) ?></textarea>
            <input type="file" name="gambar" accept="image/*">
            <button type="submit">Simpan Perubahan</button>
            <a href="admin.php" style="margin-left: 10px;">Batal</a>
        </form>
    </div>
</body>
</html>