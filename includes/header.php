<?php
/**
 * Header Component
 * TeWuNeed E-Commerce Website
 */

if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/functions.php';
}

$currentUser = getCurrentUser();
$cartCount = getCartCount();
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?><?= SITE_NAME ?></title>
    
    <!-- Bootstrap CSS (Local) -->
    <link href="<?= SITE_URL ?>/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome - Icons CSS (inline fallback) -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/amazon-style.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/home.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/ui-enhancement.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/button-styles.css">
    <?php if (isset($extraCss)): ?>
        <?php foreach ($extraCss as $css): ?>
        <link rel="stylesheet" href="<?= SITE_URL ?>/css/<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        :root {
            /* Premium Blue Gradient Palette */
            --primary-gradient: linear-gradient(135deg, #1a237e 0%, #283593 50%, #3949ab 100%);
            --primary-blue: #1a237e;
            --primary-blue-light: #3949ab;
            --primary-blue-dark: #0d1333;
            
            /* Vibrant Yellow/Gold Accents */
            --accent-gradient: linear-gradient(135deg, #FFD54F 0%, #FFB300 50%, #FF8F00 100%);
            --accent-yellow: #FFB300;
            --accent-yellow-light: #FFD54F;
            --accent-yellow-dark: #FF8F00;
            
            /* Modern UI Colors */
            --text-dark: #1a1a2e;
            --text-muted: #6c757d;
            --bg-light: #f8f9fa;
            --border-color: #e9ecef;
            
            /* Premium Effects */
            --shadow-sm: 0 2px 8px rgba(26, 35, 126, 0.08);
            --shadow-md: 0 4px 20px rgba(26, 35, 126, 0.12);
            --shadow-lg: 0 8px 40px rgba(26, 35, 126, 0.16);
            --shadow-glow: 0 0 30px rgba(255, 179, 0, 0.3);
        }
        
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        /* Premium Top Info Bar with Shimmer */
        .top-bar {
            background: linear-gradient(90deg, var(--primary-blue-dark), #1a1a3e, var(--primary-blue-dark));
            padding: 10px 0;
            font-size: 0.85rem;
            position: relative;
            overflow: hidden;
        }
        
        .top-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        .top-bar-content {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            color: rgba(255,255,255,0.9);
        }
        
        .promo-highlight {
            background: var(--accent-gradient);
            color: var(--primary-blue-dark);
            padding: 6px 18px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 0 20px rgba(255, 179, 0, 0.4);
            animation: pulse-glow 2s ease-in-out infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 15px rgba(255, 179, 0, 0.3); }
            50% { box-shadow: 0 0 30px rgba(255, 179, 0, 0.5); }
        }
        
        /* Premium Main Header with Gradient */
        .main-header {
            background: var(--primary-gradient);
            border-bottom: none;
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 14px 0;
            box-shadow: 0 4px 30px rgba(26, 35, 126, 0.25);
        }
        
        .main-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        }
        
        .main-header.scrolled {
            background: linear-gradient(135deg, rgba(26, 35, 126, 0.98) 0%, rgba(40, 53, 147, 0.98) 100%);
            backdrop-filter: blur(20px);
        }
        
        /* Premium Logo with Gradient Text */
        .brand-logo {
            font-weight: 800;
            font-size: 1.7rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            letter-spacing: -0.5px;
            padding: 10px 16px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        
        .brand-logo:hover {
            transform: translateY(-2px);
            background: rgba(255,255,255,0.08);
        }
        
        .brand-logo .brand-part1 {
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .brand-logo .brand-part2 {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 2px 4px rgba(255, 179, 0, 0.3));
        }
        
        /* Premium Search Bar with Glow Effect */
        .search-container {
            position: relative;
            max-width: 700px;
            margin: 0 auto;
            flex: 1;
        }
        
        .search-form {
            display: flex;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            background: rgba(255,255,255,0.95);
            transition: all 0.3s ease;
        }
        
        .search-form:focus-within {
            box-shadow: 0 0 0 3px rgba(255, 179, 0, 0.4), 0 8px 30px rgba(255, 179, 0, 0.2);
            transform: translateY(-2px);
        }
        
        .search-input {
            flex: 1;
            padding: 14px 24px;
            border: none;
            font-size: 15px;
            background: transparent;
            font-weight: 400;
        }
        
        .search-input::placeholder {
            color: #9ca3af;
        }
        
        .search-input:focus {
            outline: none;
        }
        
        .search-btn {
            padding: 0 28px;
            border: none;
            background: var(--accent-gradient);
            color: var(--primary-blue-dark);
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .search-btn:hover {
            filter: brightness(1.1);
            transform: scale(1.02);
        }
        
        /* Premium Action Buttons with Glass Effect */
        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 10px 14px;
            border-radius: 12px;
            text-decoration: none;
            color: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            min-width: 60px;
            backdrop-filter: blur(4px);
        }
        
        .action-btn:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            color: #ffffff;
        }
        
        .action-btn .btn-icon {
            font-size: 1.4rem;
            margin-bottom: 4px;
        }
        
        .action-btn .btn-label {
            font-size: 11px;
            font-weight: 600;
            color: rgba(255,255,255,0.9);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .cart-badge {
            position: absolute;
            top: 2px;
            right: 8px;
            background: var(--accent-gradient);
            color: var(--primary-blue-dark);
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 12px;
            font-weight: 700;
            min-width: 22px;
            height: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(255, 179, 0, 0.4);
        }
        
        /* Premium Auth Buttons */
        .btn-login {
            padding: 10px 20px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 25px;
            color: #ffffff;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            background: rgba(255,255,255,0.08);
            transition: all 0.3s ease;
            backdrop-filter: blur(4px);
        }
        
        .btn-login:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
            color: white;
        }
        
        .btn-register {
            padding: 10px 24px;
            border: none;
            border-radius: 25px;
            background: var(--accent-gradient);
            color: var(--primary-blue-dark);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 179, 0, 0.3);
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 179, 0, 0.4);
            filter: brightness(1.1);
        }
        
        /* Premium Navigation Bar with Gradient */
        .nav-bar {
            background: linear-gradient(90deg, rgba(57, 73, 171, 0.95) 0%, rgba(40, 53, 147, 0.95) 50%, rgba(57, 73, 171, 0.95) 100%);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .nav-menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 8px 0;
            margin: 0;
            list-style: none;
        }
        
        .nav-menu .nav-link {
            display: block;
            color: rgba(255,255,255,0.9);
            padding: 10px 18px;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }
        
        .nav-menu .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--accent-gradient);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-menu .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        
        .nav-menu .nav-link:hover::before {
            width: 80%;
        }
        
        .nav-menu .nav-link.active {
            background: rgba(255,255,255,0.15);
            font-weight: 600;
        }
        
        .nav-menu .nav-link.active::before {
            width: 80%;
        }
        
        /* Dropdown */
        .dropdown-menu {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            padding: 8px;
        }
        
        .dropdown-item {
            padding: 10px 14px;
            border-radius: 6px;
            font-weight: 500;
        }
        
        .dropdown-item:hover {
            background: var(--bg-light);
            color: var(--primary-blue);
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .mobile-menu-btn {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: #fff;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    
    <!-- Main Header -->
    <header class="main-header">
        <div class="container py-3">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-auto">
                    <a href="<?= SITE_URL ?>/index.php" class="brand-logo">
                        <span class="brand-part1">TEWU</span><span class="brand-part2">NEED</span>
                    </a>
                </div>
                
                <!-- Search Bar -->
                <div class="col d-none d-md-block">
                    <form action="<?= SITE_URL ?>/search.php" method="GET" class="search-container">
                        <div class="search-form">
                            <input type="text" name="q" class="search-input" placeholder="Cari produk yang Anda butuhkan..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                            <button type="submit" class="search-btn">Cari</button>
                        </div>
                    </form>
                </div>
                
                <!-- User Actions -->
                <div class="col-auto d-flex align-items-center gap-2">
                    <!-- Cart -->
                    <a href="<?= SITE_URL ?>/cart.php" class="action-btn">
                        <i class="fas fa-shopping-cart btn-icon"></i>
                        <span class="btn-label">Keranjang</span>
                        <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <!-- Wishlist -->
                    <?php if ($currentUser): ?>
                    <a href="<?= SITE_URL ?>/wishlist.php" class="action-btn d-none d-md-flex">
                        <i class="fas fa-heart btn-icon"></i>
                        <span class="btn-label">Wishlist</span>
                    </a>
                    <?php endif; ?>
                    
                    <!-- User Menu -->
                    <?php if ($currentUser): ?>
                    <div class="dropdown">
                        <button class="action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <?php if ($currentUser['avatar']): ?>
                            <img src="<?= SITE_URL ?>/uploads/avatars/<?= htmlspecialchars($currentUser['avatar']) ?>" alt="Avatar" class="user-avatar">
                            <?php else: ?>
                            <i class="fas fa-user-circle btn-icon"></i>
                            <?php endif; ?>
                            <span class="btn-label"><?= htmlspecialchars($currentUser['first_name']) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/my_account.php">Akun Saya</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/orders.php">Pesanan Saya</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>/wishlist.php">Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout.php">Keluar</a></li>
                        </ul>
                    </div>
                    <?php else: ?>
                    <div class="d-flex gap-2 ms-2">
                        <a href="<?= SITE_URL ?>/login.php" class="btn-login">Masuk</a>
                        <a href="<?= SITE_URL ?>/signup.php" class="btn-register d-none d-md-block">Daftar</a>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-menu-btn d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="nav-bar d-none d-md-block">
            <div class="container">
                <ul class="nav-menu">
                    <li>
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="<?= SITE_URL ?>/index.php">Beranda</a>
                    </li>
                    <?php foreach ($categories as $category): ?>
                    <li>
                        <a class="nav-link" href="<?= SITE_URL ?>/category.php?slug=<?= htmlspecialchars($category['slug']) ?>">
                            <?= htmlspecialchars($category['name']) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <li>
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>" href="<?= SITE_URL ?>/orders.php">Pesanan Saya</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    
    <!-- Mobile Menu Offcanvas -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">
                <span class="text-primary">TEWU</span><span class="text-warning">NEED</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <!-- Mobile Search -->
            <form action="<?= SITE_URL ?>/search.php" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Cari produk...">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                </div>
            </form>
            
            <!-- Mobile Navigation -->
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/index.php"><i class="fas fa-home me-2"></i>Home</a>
                </li>
                <?php foreach ($categories as $category): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/category.php?slug=<?= htmlspecialchars($category['slug']) ?>">
                        <i class="fas fa-tag me-2"></i><?= htmlspecialchars($category['name']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/cart.php"><i class="fas fa-shopping-cart me-2"></i>Keranjang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/orders.php"><i class="fas fa-box me-2"></i>Pesanan</a>
                </li>
                <?php if ($currentUser): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/my_account.php"><i class="fas fa-user me-2"></i>Akun Saya</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="<?= SITE_URL ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Keluar</a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/login.php"><i class="fas fa-sign-in-alt me-2"></i>Masuk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= SITE_URL ?>/signup.php"><i class="fas fa-user-plus me-2"></i>Daftar</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    
    <!-- Main Content Container -->
    <main>
        <?php displayFlash(); ?>
