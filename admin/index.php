<?php
// Admin Login Page
require_once __DIR__ . '/../includes/config.php';

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

// Redirect if already logged in
if (isAdminLoggedIn()) {
    redirect(ADMIN_URL . '/dashboard.php');
}

$error = '';

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'ইমেইল এবং পাসওয়ার্ড দিন';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            
            // Update last login
            $stmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$admin['id']]);
            
            logActivity('login', 'অ্যাডমিন লগইন করেছেন');
            redirect(ADMIN_URL . '/dashboard.php');
        } else {
            $error = 'ভুল ইমেইল বা পাসওয়ার্ড';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অ্যাডমিন লগইন - <?= clean(getSetting('site_name', 'BhaloBuy')) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 20px;
        }
        .login-card {
            background: #fff;
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo i {
            font-size: 48px;
            color: #e74c3c;
            margin-bottom: 12px;
        }
        .login-logo h1 {
            font-size: 24px;
            color: #1a1a2e;
            margin: 0;
        }
        .login-logo p {
            color: #666;
            font-size: 14px;
            margin-top: 4px;
        }
        .login-card .form-group {
            margin-bottom: 20px;
        }
        .login-card label {
            display: block;
            font-weight: 500;
            margin-bottom: 6px;
            color: #333;
        }
        .login-card input[type="email"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Noto Sans Bengali', sans-serif;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        .login-card input:focus {
            border-color: #e74c3c;
            outline: none;
        }
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Noto Sans Bengali', sans-serif;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(231,76,60,0.4);
        }
        .login-error {
            background: #fff5f5;
            color: #e74c3c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
            border-left: 4px solid #e74c3c;
        }
        .login-info {
            background: #f0f8ff;
            color: #3498db;
            padding: 12px;
            border-radius: 8px;
            margin-top: 16px;
            font-size: 13px;
            border-left: 4px solid #3498db;
        }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-logo">
                <i class="fas fa-store"></i>
                <h1><?= clean(getSetting('site_name', 'BhaloBuy')) ?></h1>
                <p>অ্যাডমিন প্যানেল</p>
            </div>
            
            <?php if ($error): ?>
                <div class="login-error">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> ইমেইল</label>
                    <input type="email" name="email" value="<?= clean($_POST['email'] ?? '') ?>" placeholder="admin@bhalobuy.com" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> পাসওয়ার্ড</label>
                    <input type="password" name="password" placeholder="আপনার পাসওয়ার্ড" required>
                </div>
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> লগইন করুন
                </button>
            </form>
            
            <div class="login-info">
                <strong>ডিফল্ট লগইন:</strong><br>
                ইমেইল: admin@bhalobuy.com<br>
                পাসওয়ার্ড: password
            </div>
        </div>
    </div>
</body>
</html>
