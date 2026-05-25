<?php
// ============================================
// FILE: index.php
// ============================================
require_once 'config.php';

// Statistik
$total_laporan = $conn->query("SELECT COUNT(*) as total FROM laporan")->fetch_assoc()['total'] ?? 0;
$total_diproses = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status IN ('ditindaklanjuti', 'dikerjakan')")->fetch_assoc()['total'] ?? 0;
$total_selesai = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'selesai'")->fetch_assoc()['total'] ?? 0;

// Berita
$berita_result = $conn->query("SELECT * FROM berita ORDER BY created_at DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPBD Aceh Tenggara - Sistem Pelaporan Banjir</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f4f8; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        /* Navbar */
        .navbar { background: #0f4c81; padding: 15px 0; position: sticky; top: 0; z-index: 1000; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .logo h1 { color: white; font-size: 20px; }
        .logo p { color: #ff6b35; font-size: 12px; }
        .nav-links { display: flex; gap: 15px; flex-wrap: wrap; }
        .nav-links a { color: white; text-decoration: none; padding: 8px 16px; border-radius: 8px; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { background: #ff6b35; }
        .btn-lapor { background: #ff6b35 !important; }
        
        /* Hero */
        .hero { background: linear-gradient(135deg, #0f4c81, #0a3a5f); color: white; padding: 80px 0; text-align: center; }
        .hero h1 { font-size: 42px; margin-bottom: 20px; }
        .hero p { font-size: 18px; margin-bottom: 30px; opacity: 0.9; }
        .btn-hero { display: inline-block; background: #ff6b35; color: white; padding: 14px 35px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-hero:hover { background: #e55a2b; transform: translateY(-3px); }
        
        /* Stats */
        .stats { padding: 50px 0; background: white; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 25px; text-align: center; }
        .stat-card { padding: 25px; background: #f8fafc; border-radius: 16px; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .stat-number { font-size: 36px; font-weight: 800; color: #0f4c81; }
        .stat-label { color: #666; margin-top: 8px; }
        
        /* Berita */
        .berita-section { padding: 50px 0; }
        .section-title { font-size: 28px; margin-bottom: 30px; color: #0f4c81; border-left: 5px solid #ff6b35; padding-left: 15px; }
        .berita-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; }
        .berita-card { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: 0.3s; }
        .berita-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .berita-img { width: 100%; height: 200px; object-fit: cover; background: #0f4c81; display: flex; align-items: center; justify-content: center; font-size: 48px; }
        .berita-content { padding: 20px; }
        .berita-meta { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 12px; color: #888; }
        .kategori { background: #ff6b35; color: white; padding: 4px 12px; border-radius: 20px; font-size: 11px; }
        .berita-content h3 { font-size: 18px; margin-bottom: 10px; color: #0f4c81; }
        .berita-content p { color: #666; font-size: 14px; margin-bottom: 15px; }
        .read-more { color: #ff6b35; text-decoration: none; font-weight: 600; }
        
        /* Footer */
        .footer { background: #0f4c81; color: white; padding: 40px 0 20px; margin-top: 50px; text-align: center; }
        
        @media (max-width: 768px) {
            .hero h1 { font-size: 28px; }
            .navbar .container { flex-direction: column; text-align: center; }
            .nav-links { justify-content: center; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container">
        <div class="logo">
            <h1>🆘 BPBD Aceh Tenggara</h1>
            <p>Badan Penanggulangan Bencana Daerah</p>
        </div>
        <div class="nav-links">
            <a href="index.php" class="active">Beranda</a>
            <a href="#">Berita</a>
            <a href="#">Informasi</a>
            <a href="#">Kontak</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn-lapor">Lapor Banjir</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <h1>Sistem Pelaporan Daerah Terdampak Banjir</h1>
        <p>Laporkan banjir di wilayah Anda secara cepat dan mudah. Tim BPBD akan segera menindaklanjuti laporan Anda.</p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn-hero">Laporkan Sekarang →</a>
        <?php else: ?>
            <a href="dashboard.php" class="btn-hero">Dashboard Saya →</a>
        <?php endif; ?>
    </div>
</section>

<!-- Statistics -->
<section class="stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $total_laporan ?></div>
                <div class="stat-label">Total Laporan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_diproses ?></div>
                <div class="stat-label">Sedang Diproses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_selesai ?></div>
                <div class="stat-label">Selesai Ditangani</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Layanan Darurat</div>
            </div>
        </div>
    </div>
</section>

<!-- Berita -->
<section class="berita-section">
    <div class="container">
        <h2 class="section-title">Berita & Informasi Terkini</h2>
        <div class="berita-grid">
            <?php while($berita = $berita_result->fetch_assoc()): ?>
            <div class="berita-card">
                <div class="berita-img">📰</div>
                <div class="berita-content">
                    <div class="berita-meta">
                        <span><?= date('d M Y', strtotime($berita['created_at'])) ?></span>
                        <span class="kategori"><?= htmlspecialchars($berita['kategori']) ?></span>
                    </div>
                    <h3><?= htmlspecialchars($berita['judul']) ?></h3>
                    <p><?= htmlspecialchars(substr(strip_tags($berita['isi']), 0, 100)) ?>...</p>
                    <a href="detail_berita.php?id=<?= $berita['id'] ?>" class="read-more">Baca Selengkapnya →</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <p>&copy; 2026 BPBD Aceh Tenggara - Sistem Pelaporan Darurat Bencana Banjir</p>
        <p style="margin-top: 10px; font-size: 12px;">Call Center Darurat: 112</p>
    </div>
</footer>

</body>
</html>