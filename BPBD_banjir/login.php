<?php
// ============================================
// FILE: login.php
// ============================================
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (!isset($_POST['captcha']) || $_POST['captcha'] != $_SESSION['captcha_text']) {
        $error = "Kode captcha salah!";
    } else {
        $stmt = $conn->prepare("SELECT id, nama, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nama'] = $user['nama'];
                $_SESSION['user_email'] = $user['email'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Email tidak terdaftar!";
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
    <title>Login - BPBD Aceh Tenggara</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #0f4c81, #0a3a5f); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-box { background: white; border-radius: 20px; padding: 40px; max-width: 400px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .login-box h2 { text-align: center; color: #0f4c81; margin-bottom: 10px; }
        .login-box p { text-align: center; color: #666; margin-bottom: 30px; }
        input { width: 100%; padding: 14px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 10px; font-family: inherit; }
        input:focus { outline: none; border-color: #ff6b35; }
        button { width: 100%; padding: 14px; background: #ff6b35; color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        button:hover { background: #e55a2b; }
        .captcha { display: flex; gap: 10px; margin-bottom: 15px; }
        .captcha-code { background: #0f4c81; color: white; font-size: 28px; font-weight: bold; padding: 10px 20px; border-radius: 10px; letter-spacing: 5px; font-family: monospace; }
        .error { background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 10px; margin-bottom: 20px; }
        .register-link { text-align: center; margin-top: 20px; }
        .register-link a { color: #ff6b35; text-decoration: none; }
        .admin-link { text-align: center; margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd; }
        .admin-link a { color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Selamat Datang Kembali</h2>
        <p>Silakan login untuk melanjutkan</p>
        
        <?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            
            <div class="captcha">
                <div class="captcha-code"><?= $captcha_text ?></div>
                <input type="text" name="captcha" placeholder="Kode" style="flex:1;" required>
            </div>
            
            <button type="submit">Login</button>
        </form>
        
        <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar Sekarang</a>
        </div>
        <div class="admin-link">
            <a href="login_admin.php">🔐 Login sebagai Admin BPBD</a>
        </div>
    </div>
</body>
</html>