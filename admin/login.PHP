<?php
session_start();
include '../includes/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $message = "Username dan password harus diisi.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, password FROM admin WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $message = "Username atau password salah.";
            }
        } catch (Exception $e) {
            $message = "Terjadi kesalahan sistem.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Pengadilan Agama Sendawar</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Noto Sans', Arial, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf9 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }
        .login-header {
            background: #1a5632;
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
        }
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }
        .logo-institution {
            max-height: 60px;
            width: auto;
        }
        .header-title {
            font-size: 18px;
            font-weight: 600;
            line-height: 1.4;
        }
        .header-subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
        }
        .login-body {
            padding: 30px;
        }
        .form-group {
            margin-bottom: 22px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        .form-control:focus {
            outline: none;
            border-color: #1a5632;
            box-shadow: 0 0 0 2px rgba(26, 86, 50, 0.2);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #1a5632;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-login:hover {
            background: #154528;
        }
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #f44336;
        }
        .footer-info {
            text-align: center;
            margin-top: 25px;
            color: #7f8c8d;
            font-size: 13px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .footer-logo {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .footer-logo span {
            color: #1a5632;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo-container">
                <img src="../assets/logo.png" alt="Logo Pengadilan Agama Sendawar" class="logo-institution" onerror="this.style.display='none'">
            </div>
            <div class="header-title">PENGADILAN AGAMA SENDAWAR</div>
            <div class="header-tittle">SIMSAK</div>
             <div class="header-subtitle">Sistem Informasi Manajemen Saksi</div>
        </div>
        
        <div class="login-body">
            <?php if ($message): ?>
                <div class="error-message">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn-login">MASUK KE SISTEM</button>
            </form>
            
            <div class="footer-info">
                <div class="footer-logo">
                    <span>Pengadilan Agama Sendawar</span>
                </div>
                <div>© <?= date('Y') ?> - Sistem Administrasi Sidang</div>
                <div style="margin-top: 8px; font-size: 12px; color: #666;">
                   
                </div>
            </div>
        </div>
    </div>
</body>
</html>