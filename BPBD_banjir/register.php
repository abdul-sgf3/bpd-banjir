<?php
// ============================================
// FILE: register.php
// ============================================
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (!isset($_POST['captcha']) || $_POST['captcha'] != $_SESSION['captcha_text']) {
        $error = "Kode captcha salah!";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $success = "Registrasi berhasil! Silakan login.";
        } else {
            if ($conn->errno == 1062) {
                $error = "Email sudah terdaftar!";
            } else {
                $error = "Registrasi gagal: " . $conn->error;
            }
        }
        $stmt->close();
    }
}

$captcha_text = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ123456789"), 0, 6);
$_SESSION['captcha_text'] = $captcha_text;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - BPBD Aceh Tenggara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #0f4c81, #0a3a5f); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-box { background: white; border-radius: 20px; padding: 40px; max-width: 450px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .register-box h2 { text-align: center; color: #0f4c81; margin-bottom: 10px; }
        .register-box p { text-align: center; color: #666; margin-bottom: 30px; }
        input { width: 100%; padding: 14px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px; font-family: inherit; }
        input:focus { outline: none; border-color: #ff6b35; }
        button { width: 100%; padding: 14px; background: #ff6b35; color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { background: #e55a2b; }
        .captcha { display: flex; gap: 10px; margin-bottom: 15px; }
        .captcha-code { background: #0f4c81; color: white; font-size: 28px; font-weight: bold; padding: 10px 20px; border-radius: 10px; letter-spacing: 5px; font-family: monospace; }
        .error { background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 10px; margin-bottom: 20px; }
        .success { background: #dcfce7; color: #16a34a; padding: 12px; border-radius: 10px; margin-bottom: 20px; }
        .login-link { text-align: center; margin-top: 20px; }
        .login-link a { color: #ff6b35; text-decoration: none; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Daftar Akun Baru</h2>
        <p>Daftar untuk melaporkan banjir</p>
        
        <?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div class="success"><?= $success ?> <a href="login.php" style="color:#16a34a;">Login</a></div><?php endif; ?>
        
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password (min. 6 karakter)" required>
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
            
            <div class="captcha">
                <div class="captcha-code"><?= $captcha_text ?></div>
                <input type="text" name="captcha" placeholder="Kode" style="flex:1;" required>
            </div>
            
            <button type="submit">Daftar Sekarang</button>
        </form>
        
        <div class="login-link">
            Sudah punya akun? <a href="login.php">Login disini</a>
        </div>
    </div>
</body>
</html>