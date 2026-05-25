<?php
// ============================================
// FILE: admin.php
// ============================================
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

// Update status laporan
if (isset($_GET['update_status']) && isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    $allowed = ['diterima', 'ditindaklanjuti', 'dikerjakan', 'selesai'];
    if (in_array($status, $allowed)) {
        $conn->query("UPDATE laporan SET status = '$status' WHERE id = $id");
    }
    header("Location: admin.php");
    exit();
}

// Hapus laporan
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM laporan WHERE id = $id");
    header("Location: admin.php");
    exit();
}

// Hapus berita
if (isset($_GET['hapus_berita'])) {
    $id = (int)$_GET['hapus_berita'];
    $berita = $conn->query("SELECT gambar FROM berita WHERE id = $id")->fetch_assoc();
    if ($berita && $berita['gambar'] && file_exists($berita['gambar'])) {
        unlink($berita['gambar']);
    }
    $conn->query("DELETE FROM berita WHERE id = $id");
    header("Location: admin.php");
    exit();
}

// Tambah berita
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_berita'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $kategori = $_POST['kategori'];
    
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads_berita/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $gambar = $target_dir . time() . "_" . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $gambar);
    }
    
    $stmt = $conn->prepare("INSERT INTO berita (judul, isi, kategori, gambar) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $judul, $isi, $kategori, $gambar);
    $stmt->execute();
    header("Location: admin.php");
    exit();
}

$laporan = $conn->query("SELECT l.*, u.nama as user_nama FROM laporan l JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC");
$berita = $conn->query("SELECT * FROM berita ORDER BY created_at DESC");
$total_laporan = $conn->query("SELECT COUNT(*) as total FROM laporan")->fetch_assoc()['total'];
$total_user = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$total_berita = $conn->query("SELECT COUNT(*) as total FROM berita")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - BPBD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f4f8; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        .navbar { background: #1e3a5f; color: white; padding: 15px 0; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0; }
        .stat-card { background: white; padding: 20px; border-radius: 16px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .stat-number { font-size: 32px; font-weight: 800; color: #1e3a5f; }
        
        .card { background: white; border-radius: 16px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .card h3 { margin-bottom: 20px; color: #1e3a5f; border-left: 4px solid #e67e22; padding-left: 15px; }
        
        input, textarea, select { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px; }
        button { background: #e67e22; color: white; padding: 12px 24px; border: none; border-radius: 10px; cursor: pointer; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #1e3a5f; color: white; }
        
        .laporan-item { background: #f8fafc; padding: 20px; margin-bottom: 15px; border-radius: 12px; border-left: 5px solid #e67e22; }
        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; color: white; }
        .btn-small { padding: 5px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; margin: 2px; display: inline-block; }
        .btn-edit { background: #f39c12; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-update { background: #3498db; color: white; }
        
        footer { background: #1e3a5f; color: white; text-align: center; padding: 20px; margin-top: 40px; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <h2>🏢 BPBD - Dashboard Admin</h2>
        <div>
            <span>Admin: <?= $_SESSION['admin_email'] ?></span>
            <a href="index.php">Website</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Statistik -->
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number"><?= $total_laporan ?></div><div>Total Laporan</div></div>
        <div class="stat-card"><div class="stat-number"><?= $total_user ?></div><div>Masyarakat Terdaftar</div></div>
        <div class="stat-card"><div class="stat-number"><?= $total_berita ?></div><div>Total Berita</div></div>
    </div>

    <!-- Form Tambah Berita -->
    <div class="card">
        <h3>📝 Posting Berita Baru</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="judul" placeholder="Judul Berita" required>
            <select name="kategori">
                <option value="Berita">Berita</option>
                <option value="Cuaca Ekstrem">Cuaca Ekstrem</option>
                <option value="Kegiatan">Kegiatan</option>
                <option value="Himbauan">Himbauan</option>
                <option value="Update Bencana">Update Bencana</option>
            </select>
            <textarea name="isi" rows="5" placeholder="Isi berita lengkap..." required></textarea>
            <input type="file" name="gambar" accept="image/*">
            <button type="submit" name="tambah_berita">Publikasikan Berita</button>
        </form>
    </div>

    <!-- Daftar Berita -->
    <div class="card">
        <h3>📰 Daftar Berita</h3>
        <table>
            <thead><tr><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php while($row = $berita->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars(substr($row['judul'], 0, 50)) ?>...</td>
                    <td><?= $row['kategori'] ?></td>
                    <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                    <td>
                        <a href="edit_berita.php?id=<?= $row['id'] ?>" class="btn-small btn-edit">Edit</a>
                        <a href="?hapus_berita=<?= $row['id'] ?>" class="btn-small btn-delete" onclick="return confirm('Hapus berita?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Daftar Laporan Masyarakat -->
    <div class="card">
        <h3>📋 Laporan Masyarakat</h3>
        <?php while($row = $laporan->fetch_assoc()): 
            $status_color = ['diterima'=>'#3498db', 'ditindaklanjuti'=>'#f39c12', 'dikerjakan'=>'#e67e22', 'selesai'=>'#2ecc71'];
            $status_text = ['diterima'=>'Diterima', 'ditindaklanjuti'=>'Ditindaklanjuti', 'dikerjakan'=>'Dikerjakan', 'selesai'=>'Selesai'];
        ?>
        <div class="laporan-item">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; margin-bottom: 10px;">
                <strong>📍 <?= htmlspecialchars($row['jalan']) ?></strong>
                <span class="status-badge" style="background: <?= $status_color[$row['status']] ?>;"><?= $status_text[$row['status']] ?></span>
            </div>
            <p><strong>Pelapor:</strong> <?= htmlspecialchars($row['nama_pelapor']) ?> (<?= $row['email'] ?>)</p>
            <p><strong>Keterangan:</strong> <?= nl2br(htmlspecialchars($row['keterangan'])) ?></p>
            <?php if($row['foto'] && file_exists($row['foto'])): ?>
                <img src="<?= $row['foto'] ?>" style="max-width: 150px; border-radius: 10px;">
            <?php endif; ?>
            <div style="margin-top: 10px;">
                <a href="?update_status=1&id=<?= $row['id'] ?>&status=diterima" class="btn-small btn-update">Diterima</a>
                <a href="?update_status=1&id=<?= $row['id'] ?>&status=ditindaklanjuti" class="btn-small btn-update">Ditindaklanjuti</a>
                <a href="?update_status=1&id=<?= $row['id'] ?>&status=dikerjakan" class="btn-small btn-update">Dikerjakan</a>
                <a href="?update_status=1&id=<?= $row['id'] ?>&status=selesai" class="btn-small btn-update">Selesai</a>
                <a href="?hapus=<?= $row['id'] ?>" class="btn-small btn-delete" onclick="return confirm('Hapus laporan?')">Hapus</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<footer>
    <div class="container">
        <p>&copy; 2026 BPBD Aceh Tenggara - Sistem Pelaporan Banjir</p>
    </div>
</footer>

</body>
</html>