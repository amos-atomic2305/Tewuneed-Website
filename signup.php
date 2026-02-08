<?php
/**
 * Signup Page - Brand Consistent Design
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

$error = '';
$success = '';

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $error = 'Silakan lengkapi semua field yang wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $db = getDB();
        
        // Check if email already exists
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar. Silakan gunakan email lain.';
        } else {
            // Create user
            $hashedPassword = hashPassword($password);
            $stmt = $db->prepare("
                INSERT INTO users (email, password, first_name, last_name, phone, email_verified, status) 
                VALUES (?, ?, ?, ?, ?, 0, 'active')
            ");
            
            if ($stmt->execute([$email, $hashedPassword, $firstName, $lastName, $phone])) {
                $success = 'Registrasi berhasil! Silakan login dengan akun Anda.';
                // Clear form
                $firstName = $lastName = $email = $phone = '';
            } else {
                $error = 'Terjadi kesalahan. Silakan coba lagi.';
            }
        }
    }
}

$pageTitle = 'Daftar';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1a237e;
            --primary-blue-light: #3949ab;
            --primary-blue-dark: #0d1333;
            --accent-yellow: #FFB300;
            --accent-yellow-light: #FFD54F;
            --accent-yellow-dark: #FF8F00;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            background: #f8f9fa;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-light) 100%);
            padding: 16px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(26, 35, 126, 0.25);
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            text-decoration: none;
            display: flex;
            align-items: center;
            letter-spacing: -0.5px;
        }

        .logo-white { color: #ffffff; }
        .logo-yellow { 
            background: linear-gradient(135deg, var(--accent-yellow-light) 0%, var(--accent-yellow) 50%, var(--accent-yellow-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: rgba(255,255,255,0.8);
        }

        .header-right a {
            color: var(--accent-yellow);
            text-decoration: none;
            font-weight: 600;
        }

        /* Main Container */
        .main-container {
            min-height: 100vh;
            padding-top: 70px;
            display: flex;
        }

        /* Left Panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, var(--primary-blue-dark) 0%, var(--primary-blue) 50%, var(--primary-blue-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -150px;
            right: -150px;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,179,0,0.1);
            border-radius: 50%;
            bottom: -80px;
            left: -80px;
        }

        .promo-content {
            position: relative;
            z-index: 1;
            color: #fff;
            max-width: 500px;
            text-align: center;
        }

        .promo-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--accent-yellow-light), var(--accent-yellow));
            color: var(--primary-blue-dark);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(255, 179, 0, 0.3);
        }

        .promo-title {
            font-size: 38px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .promo-desc {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.7;
            margin-bottom: 35px;
        }

        .signin-btn {
            display: inline-block;
            padding: 14px 40px;
            background: transparent;
            border: 2px solid rgba(255,255,255,0.8);
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .signin-btn:hover {
            background: rgba(255,255,255,0.1);
            border-color: white;
            color: white;
        }

        /* Right Panel */
        .right-panel {
            flex: 1.1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #fff;
        }

        .signup-box {
            width: 100%;
            max-width: 480px;
        }

        .signup-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .signup-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 8px;
        }

        .signup-header p {
            font-size: 15px;
            color: #6c757d;
        }

        /* Social Login */
        .social-row {
            display: flex;
            gap: 14px;
            margin-bottom: 24px;
        }

        .social-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 16px;
            border: 1.5px solid #e9ecef;
            border-radius: 10px;
            background: #fff;
            font-size: 14px;
            font-weight: 600;
            color: #495057;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .social-btn:hover {
            border-color: var(--primary-blue);
            background: #f8f9ff;
        }

        .social-btn svg {
            width: 20px;
            height: 20px;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            color: #adb5bd;
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9ecef;
        }

        /* Form */
        .form-row {
            display: flex;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 18px;
            flex: 1;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            padding: 13px 16px;
            font-size: 14px;
            font-family: inherit;
            border: 1.5px solid #e9ecef;
            border-radius: 10px;
            background: #f8f9fa;
            color: #212529;
            transition: all 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(26, 35, 126, 0.1);
        }

        .form-input::placeholder {
            color: #adb5bd;
        }

        /* Alerts */
        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            color: #c53030;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            border-radius: 10px;
            color: #22543d;
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* Submit */
        .btn-submit {
            width: 100%;
            padding: 15px 24px;
            font-size: 16px;
            font-weight: 700;
            font-family: inherit;
            color: var(--primary-blue-dark);
            background: linear-gradient(135deg, var(--accent-yellow-light) 0%, var(--accent-yellow) 50%, var(--accent-yellow-dark) 100%);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(255, 179, 0, 0.35);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 179, 0, 0.45);
            filter: brightness(1.05);
        }

        /* Terms */
        .terms-text {
            font-size: 12px;
            color: #6c757d;
            text-align: center;
            margin-top: 18px;
            line-height: 1.6;
        }

        .terms-text a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
        }

        .terms-text a:hover {
            text-decoration: underline;
        }

        /* Login Link */
        .login-section {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e9ecef;
        }

        .login-section p {
            font-size: 15px;
            color: #6c757d;
        }

        .login-section a {
            color: var(--primary-blue);
            font-weight: 700;
            text-decoration: none;
        }

        .login-section a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .left-panel {
                display: none;
            }

            .main-container {
                justify-content: center;
            }

            .right-panel {
                max-width: 100%;
                padding: 40px 24px;
            }
        }

        @media (max-width: 480px) {
            .header {
                padding: 14px 20px;
            }

            .social-row {
                flex-direction: column;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }

            .signup-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <a href="<?= SITE_URL ?>/index.php" class="logo">
            <span class="logo-white">TEWU</span><span class="logo-yellow">NEED</span>
        </a>
        <div class="header-right">
            <span>Butuh bantuan?</span>
            <a href="#">Hubungi Kami</a>
        </div>
    </header>

    <!-- Main -->
    <main class="main-container">
        <!-- Left Panel -->
        <div class="left-panel">
            <div class="promo-content">
                <div class="promo-badge">✨ Bergabung Sekarang</div>
                <h2 class="promo-title">Sudah Punya Akun?</h2>
                <p class="promo-desc">Masuk sekarang dan nikmati berbagai penawaran menarik dari kami!</p>
                <a href="<?= SITE_URL ?>/login.php" class="signin-btn">SIGN IN</a>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="signup-box">
                <div class="signup-header">
                    <h1>Buat Akun Baru</h1>
                    <p>Daftar untuk mulai berbelanja di TewuNeed</p>
                </div>

                <!-- Social -->
                <div class="social-row">
                    <button type="button" class="social-btn">
                        <svg viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                        Google
                    </button>
                    <button type="button" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </button>
                </div>

                <div class="divider">atau daftar dengan email</div>

                <?php if ($error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
                <?php endif; ?>

                <?php if ($success): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <?= csrfInput() ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="first_name">Nama Depan *</label>
                            <input type="text" id="first_name" name="first_name" class="form-input" placeholder="Nama depan" value="<?= htmlspecialchars($firstName ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last_name">Nama Belakang *</label>
                            <input type="text" id="last_name" name="last_name" class="form-input" placeholder="Nama belakang" value="<?= htmlspecialchars($lastName ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="contoh@email.com" value="<?= htmlspecialchars($email ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">No. Telepon</label>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($phone ?? '') ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="password">Password *</label>
                            <input type="password" id="password" name="password" class="form-input" placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="confirm_password">Konfirmasi *</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-input" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">DAFTAR SEKARANG</button>
                </form>

                <p class="terms-text">
                    Dengan mendaftar, Anda menyetujui <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> kami.
                </p>

                <div class="login-section">
                    <p>Sudah punya akun? <a href="<?= SITE_URL ?>/login.php">Login di sini</a></p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
