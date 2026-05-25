<?php
// ============================================
// FILE: dashboard.php - DIPERBAIKI
// ============================================
require_once 'config.php';

// CEK LOGIN DENGAN VALIDASI DATABASE
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// VALIDASI: Cek apakah user_id benar-benar ada di database
$check_user = $conn->prepare("SELECT id, nama, email FROM users WHERE id = ?");
$check_user->bind_param("i", $user_id);
$check_user->execute();
$user_result = $check_user->get_result();

if ($user_result->num_rows == 0) {
    // User tidak ditemukan, hapus session
    session_destroy();
    header("Location: login.php?error=session_invalid");
    exit();
}

$user_data = $user_result->fetch_assoc();
$user_nama = $user_data['nama'];
$user_email = $user_data['email'];

// Proses submit laporan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_laporan'])) {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $jalan = $_POST['jalan'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    $gps_lat = $_POST['gps_lat'] ?? '';
    $gps_lng = $_POST['gps_lng'] ?? '';
    
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = $target_dir . time() . "_" . rand(1000, 9999) . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
    }
    
    $stmt = $conn->prepare("INSERT INTO laporan (user_id, nama_pelapor, email, jalan, foto, keterangan, gps_lat, gps_lng) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $user_id, $nama, $email, $jalan, $foto, $keterangan, $gps_lat, $gps_lng);
    
    if ($stmt->execute()) {
        echo "<script>alert('✅ Laporan berhasil dikirim!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal mengirim laporan: " . addslashes($stmt->error) . "');</script>";
    }
    $stmt->close();
}

// Ambil data laporan
$laporan_result = $conn->query("SELECT * FROM laporan WHERE user_id = $user_id ORDER BY created_at DESC");

// Statistik untuk grafik
$stats = ['diterima'=>0, 'ditindaklanjuti'=>0, 'dikerjakan'=>0, 'selesai'=>0];
$result = $conn->query("SELECT status, COUNT(*) as total FROM laporan WHERE user_id = $user_id GROUP BY status");
while($row = $result->fetch_assoc()) {
    $stats[$row['status']] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BPBD Aceh Tenggara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f4f8; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        /* Navbar */
        .navbar { background: #0f4c81; padding: 15px 0; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; }
        
        /* Dashboard Header */
        .dashboard-header { background: linear-gradient(135deg, #0f4c81, #0a3a5f); color: white; padding: 30px; border-radius: 20px; margin: 30px 0; }
        
        /* Cards */
        .card { background: white; border-radius: 16px; padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .card h3 { margin-bottom: 20px; color: #0f4c81; }
        
        /* Form */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; font-family: inherit; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn-primary { background: #ff6b35; color: white; padding: 12px 24px; border: none; border-radius: 10px; cursor: pointer; font-weight: 600; width: 100%; }
        .btn-secondary { background: #0f4c81; color: white; padding: 10px 20px; border: none; border-radius: 10px; cursor: pointer; }
        
        /* Laporan Card */
        .laporan-item { background: #f8fafc; border-left: 5px solid #ff6b35; padding: 20px; margin-bottom: 15px; border-radius: 12px; }
        .laporan-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; }
        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; color: white; }
        
        footer { background: #0f4c81; color: white; text-align: center; padding: 20px; margin-top: 40px; }
        
        @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } .navbar .container { flex-direction: column; text-align: center; } }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <h2 style="color: white;">🆘 BPBD Aceh Tenggara</h2>
        <div>
            <span style="color: white;">Halo, <?= htmlspecialchars($user_nama) ?></span>
            <a href="index.php">Beranda</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Welcome Header -->
    <div class="dashboard-header">
        <h1>Halo, <?= htmlspecialchars($user_nama) ?>! 👋</h1>
        <p>Silakan laporkan banjir di wilayah Anda. Tim BPBD akan segera merespon laporan Anda.</p>
    </div>

    <!-- Form Laporan -->
    <div class="card">
        <h3>📝 Buat Laporan Banjir Baru</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($user_nama) ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user_email) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Alamat / Nama Jalan</label>
                <input type="text" name="jalan" placeholder="Contoh: Jl. Leuser Gg. Melati No. 10" required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="4" placeholder="Deskripsikan kondisi banjir (tinggi air, jumlah warga terdampak, dll)" required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Foto Banjir</label>
                    <input type="file" name="foto" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Lokasi GPS</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="text" id="gps_lat" name="gps_lat" placeholder="Latitude" readonly>
                        <input type="text" id="gps_lng" name="gps_lng" placeholder="Longitude" readonly>
                    </div>
                    <button type="button" id="getLocationBtn" class="btn-secondary" style="margin-top: 8px; width: 100%;">📍 Ambil Lokasi GPS</button>
                </div>
            </div>
            <button type="submit" name="submit_laporan" class="btn-primary">Kirim Laporan ke BPBD</button>
        </form>
    </div>

    <!-- Grafik Statistik -->
    <div class="card">
        <h3>📊 Statistik Laporan Saya</h3>
        <canvas id="statusChart" height="100"></canvas>
    </div>

    <!-- Riwayat Laporan -->
    <div class="card">
        <h3>📋 Riwayat Laporan Saya</h3>
        <?php if ($laporan_result && $laporan_result->num_rows > 0): ?>
            <?php while($lapor = $laporan_result->fetch_assoc()): 
                $status_color = ['diterima'=>'#3498db', 'ditindaklanjuti'=>'#f39c12', 'dikerjakan'=>'#e67e22', 'selesai'=>'#2ecc71'];
                $status_text = ['diterima'=>'Diterima', 'ditindaklanjuti'=>'Ditindaklanjuti', 'dikerjakan'=>'Dikerjakan', 'selesai'=>'Selesai'];
            ?>
            <div class="laporan-item">
                <div class="laporan-header">
                    <strong>📍 <?= htmlspecialchars($lapor['jalan']) ?></strong>
                    <span class="status-badge" style="background: <?= $status_color[$lapor['status']] ?>;"><?= $status_text[$lapor['status']] ?></span>
                </div>
                <p><?= nl2br(htmlspecialchars($lapor['keterangan'])) ?></p>
                <?php if($lapor['foto'] && file_exists($lapor['foto'])): ?>
                    <img src="<?= $lapor['foto'] ?>" style="max-width: 150px; border-radius: 10px; margin-top: 10px;">
                <?php endif; ?>
                <div style="font-size: 12px; color: #666; margin-top: 10px;">
                    📅 <?= date('d M Y H:i', strtotime($lapor['created_at'])) ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; color: #666; padding: 40px;">Belum ada laporan. Buat laporan pertama Anda!</p>
        <?php endif; ?>
    </div>
</div>

<footer>
    <div class="container">
        <p>&copy; 2026 BPBD Aceh Tenggara - Sistem Pelaporan Darurat Bencana Banjir</p>
    </div>
</footer>

<script>
    // Chart.js
    const ctx = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Diterima', 'Ditindaklanjuti', 'Dikerjakan', 'Selesai'],
            datasets: [{
                label: 'Jumlah Laporan',
                data: [<?= $stats['diterima'] ?>, <?= $stats['ditindaklanjuti'] ?>, <?= $stats['dikerjakan'] ?>, <?= $stats['selesai'] ?>],
                backgroundColor: ['#3498db', '#f39c12', '#e67e22', '#2ecc71'],
                borderRadius: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: true }
    });

    // GPS
    document.getElementById('getLocationBtn').addEventListener('click', function() {
        if (navigator.geolocation) {
            this.innerHTML = '⏳ Mengambil lokasi...';
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    document.getElementById('gps_lat').value = position.coords.latitude;
                    document.getElementById('gps_lng').value = position.coords.longitude;
                    document.getElementById('getLocationBtn').innerHTML = '✅ Lokasi Terambil';
                    document.getElementById('getLocationBtn').style.background = '#2ecc71';
                },
                function(error) {
                    alert('Gagal mengambil lokasi: ' + error.message);
                    document.getElementById('getLocationBtn').innerHTML = '📍 Ambil Lokasi GPS';
                }
            );
        } else {
            alert("Browser tidak mendukung GPS");
        }
    });
</script>

</body>
</html>