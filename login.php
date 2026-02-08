<?php
/**
 * Login Page - Brand Consistent Design
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Silakan masukkan email dan password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && verifyPassword($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $productId => $item) {
                    addToCart($productId, $item['quantity']);
                }
                unset($_SESSION['cart']);
            }
            
            setFlash('success', 'Selamat datang kembali, ' . $user['first_name'] . '!');
            $redirectUrl = $_SESSION['redirect_url'] ?? SITE_URL . '/index.php';
            unset($_SESSION['redirect_url']);
            header('Location: ' . $redirectUrl);
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - <?= SITE_NAME ?></title>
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

        .header-right a:hover {
            text-decoration: underline;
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
            font-size: 42px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .promo-desc {
            font-size: 17px;
            opacity: 0.95;
            line-height: 1.7;
            margin-bottom: 40px;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 15px;
            font-weight: 500;
        }

        .feature-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--accent-yellow-light), var(--accent-yellow));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--primary-blue-dark);
            box-shadow: 0 4px 15px rgba(255, 179, 0, 0.3);
        }

        /* Right Panel */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #fff;
        }

        .login-box {
            width: 100%;
            max-width: 440px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .login-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 8px;
        }

        .login-header p {
            font-size: 15px;
            color: #6c757d;
        }

        /* Social Login */
        .social-row {
            display: flex;
            gap: 14px;
            margin-bottom: 28px;
        }

        .social-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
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
            margin-bottom: 28px;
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
        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 15px 18px;
            padding-left: 50px;
            font-size: 15px;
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

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            font-size: 17px;
        }

        .form-input:focus + .input-icon {
            color: var(--primary-blue);
        }

        .toggle-pw {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #adb5bd;
            cursor: pointer;
            font-size: 17px;
            padding: 4px;
        }

        .toggle-pw:hover {
            color: var(--primary-blue);
        }

        /* Options */
        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #495057;
            cursor: pointer;
        }

        .checkbox-label input {
            width: 18px;
            height: 18px;
            accent-color: var(--primary-blue);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 14px;
            font-weight: 600;
            color: var(--primary-blue);
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Error */
        .alert-error {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            color: #c53030;
            font-size: 14px;
            margin-bottom: 22px;
        }

        /* Submit */
        .btn-submit {
            width: 100%;
            padding: 16px 24px;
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

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Register */
        .register-section {
            text-align: center;
            margin-top: 32px;
            padding-top: 28px;
            border-top: 1px solid #e9ecef;
        }

        .register-section p {
            font-size: 15px;
            color: #6c757d;
        }

        .register-section a {
            color: var(--primary-blue);
            font-weight: 700;
            text-decoration: none;
        }

        .register-section a:hover {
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

            .options-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .login-header h1 {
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
                <div class="promo-badge">🛒 Platform Belanja Terpercaya</div>
                <h2 class="promo-title">Temukan Produk<br>Impianmu di TewuNeed</h2>
                <p class="promo-desc">Belanja ribuan produk berkualitas dari seller terpercaya dengan harga terbaik. Transaksi aman, pengiriman cepat!</p>
                
                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-truck"></i></div>
                        <span>Gratis Ongkir ke Seluruh Indonesia</span>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <span>Garansi Uang Kembali 100%</span>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-headset"></i></div>
                        <span>Layanan Pelanggan 24/7</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="login-box">
                <div class="login-header">
                    <h1>Masuk ke Akun</h1>
                    <p>Selamat datang kembali! Silakan masuk untuk melanjutkan.</p>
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

                <div class="divider">atau masuk dengan email</div>

                <?php if ($error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <?= csrfInput() ?>

                    <div class="form-group">
                        <label class="form-label" for="email">Alamat Email</label>
                        <div class="input-wrapper">
                            <input type="email" id="email" name="email" class="form-input" placeholder="contoh@email.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required autofocus>
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan password Anda" required>
                            <i class="fas fa-lock input-icon"></i>
                            <button type="button" class="toggle-pw" onclick="togglePassword()">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="options-row">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>
                        <a href="<?= SITE_URL ?>/reset.php" class="forgot-link">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn-submit">Masuk</button>
                </form>

                <div class="register-section">
                    <p>Belum punya akun? <a href="<?= SITE_URL ?>/signup.php">Daftar Sekarang</a></p>
                </div>
            </div>
        </div>
    </main>

    <script>
        function togglePassword() {
            const pw = document.getElementById('password');
            const icon = document.querySelector('.toggle-pw i');
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pw.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
