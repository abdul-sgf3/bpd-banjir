<?php
// =============================================
// LOGIN KHUSUS ADMIN BPBD - DIPERBAIKI
// =============================================
require_once 'config.php';

// Jika sudah login, redirect ke admin panel
if (isset($_SESSION['admin_id']) && isset($_SESSION['admin_email'])) {
    header("Location: admin.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Debug - cek apakah email dan password terisi
    if (empty($email) || empty($password)) {
        $error = "Email dan password harus diisi!";
    } else {
        // Gunakan prepared statement untuk keamanan
        $stmt = $conn->prepare("SELECT id, email, password FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($admin = $result->fetch_assoc()) {
            // Verifikasi password
            if (password_verify($password, $admin['password'])) {
                // Set session
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_login_time'] = time();
                
                // Redirect ke admin panel
                header("Location: admin.php");
                exit();
            } else {
                $error = "Password salah!";
                // Debug: echo "Password hash di DB: " . $admin['password'];
            }
        } else {
            $error = "Email tidak ditemukan!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin BPBD</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background: linear-gradient(135deg, #0f4c81, #1e6ba8); min-height: 100vh; display: flex; align-items: center; justify-content: center;">

<div class="form-card" style="max-width: 400px; width: 100%; margin: 20px;">
    <div style="text-align: center; margin-bottom: 24px;">
        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #ff6b35, #e55a2b); border-radius: 30px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 28px;">
            👨‍💼
        </div>
        <h2>Login Admin BPBD</h2>
        <p class="form-subtitle">Aksus khusus petugas BPBD</p>
    </div>

    <?php if ($error): ?>
        <div style="background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 12px; margin-bottom: 20px;">
            <i class="fas fa-exclamation-circle"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['debug'])): ?>
        <div style="background: #fff3e0; color: #f57c00; padding: 12px; border-radius: 12px; margin-bottom: 20px; font-size: 12px;">
            <strong>Debug Mode:</strong><br>
            Cek tabel admin: 
            <?php 
            $result = $conn->query("SELECT id, email FROM admin");
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "ID: " . $row['id'] . " - Email: " . $row['email'] . "<br>";
                }
            } else {
                echo "Tidak ada data admin! Silakan jalankan reset_admin.php";
            }
            ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email Admin</label>
            <input type="email" name="email" placeholder="admin@gmail.com" value="admin@gmail.com" required>
        </div>
        
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" name="password" placeholder="Masukkan password admin" required>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: #ff6b35;">
            <i class="fas fa-sign-in-alt"></i> Login sebagai Admin
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
        <p><a href="index.php" style="color: var(--gray);"><i class="fas fa-arrow-left"></i> Kembali ke Website</a></p>
        <p style="margin-top: 12px; font-size: 12px; color: #999;">
            <a href="?debug=1" style="color: #999;">Debug Mode</a>
        </p>
    </div>
</div>

</body>
</html><?php
// ============================================
// FILE: login_admin.php
// ============================================
require_once 'config.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, email, password FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($admin = $result->fetch_assoc()) {
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            header("Location: admin.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin BPBD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #1e3a5f, #0f2b44); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-box { background: white; border-radius: 20px; padding: 40px; max-width: 400px; width: 100%; }
        .login-box h2 { text-align: center; color: #1e3a5f; margin-bottom: 10px; }
        .login-box p { text-align: center; color: #666; margin-bottom: 30px; }
        input { width: 100%; padding: 14px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px; }
        button { width: 100%; padding: 14px; background: #e67e22; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .error { background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 10px; margin-bottom: 20px; }
        .info { background: #e3f2fd; padding: 12px; border-radius: 10px; margin-top: 20px; font-size: 12px; text-align: center; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🔐 Admin BPBD</h2>
        <p>Aksus khusus petugas</p>
        
        <?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Email Admin" value="admin@gmail.com" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login sebagai Admin</button>
        </form>
        
        <div class="info">
            <strong>Info Login:</strong><br>
            Email: admin@gmail.com<br>
            Password: admin123
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" style="color: #666;">← Kembali ke Website</a>
        </div>
    </div>
</body>
</html>