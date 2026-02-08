<?php
/**
 * Home Page
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

$pageTitle = 'Home';
$featuredProducts = getFeaturedProducts(12);
$categories = getCategories();

include 'includes/header.php';
?>

<!-- Professional Hero Section -->
<section class="container mt-4">
    <style>
        .hero-professional {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1e40af 100%);
            border-radius: 24px;
            overflow: hidden;
            position: relative;
        }
        
        .hero-professional::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            padding: 60px 50px;
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(251, 191, 36, 0.15);
            border: 1px solid rgba(251, 191, 36, 0.3);
            color: #fbbf24;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 24px;
        }
        
        .hero-title {
            font-size: 3.2rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }
        
        .hero-title .highlight {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-desc {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 32px;
            max-width: 480px;
        }
        
        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1e3a8a;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
        }
        
        .hero-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
            color: #1e3a8a;
        }
        
        .hero-features {
            display: flex;
            gap: 24px;
            margin-top: 40px;
        }
        
        .hero-feature {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        .hero-feature-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
        }
        
        .hero-image-container {
            position: relative;
            height: 100%;
            min-height: 450px;
        }
        
        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .hero-image-overlay {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 80px;
            background: linear-gradient(90deg, #1e3a8a 0%, transparent 100%);
        }
        
        @media (max-width: 991px) {
            .hero-title { font-size: 2.2rem; }
            .hero-content { padding: 40px 30px; }
            .hero-features { flex-direction: column; gap: 12px; }
        }
    </style>
    
    <div class="hero-professional">
        <div class="row g-0">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge">
                        Promo Spesial Bulan Ini
                    </div>
                    <h1 class="hero-title">
                        Belanja <span class="highlight">Mudah</span> & <span class="highlight">Hemat</span> dari Rumah
                    </h1>
                    <p class="hero-desc">
                        Temukan ribuan produk berkualitas dengan harga terbaik. Pengiriman cepat ke seluruh Indonesia dengan jaminan kepuasan 100%.
                    </p>
                    <a href="<?= SITE_URL ?>/products.php" class="hero-cta">
                        Mulai Belanja
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                    </a>
                    <div class="hero-features">
                        <div class="hero-feature">
                            <span class="hero-feature-icon"><i class="fas fa-check"></i></span>
                            Gratis Ongkir
                        </div>
                        <div class="hero-feature">
                            <span class="hero-feature-icon"><i class="fas fa-check"></i></span>
                            Garansi Resmi
                        </div>
                        <div class="hero-feature">
                            <span class="hero-feature-icon"><i class="fas fa-check"></i></span>
                            Bayar di Tempat
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-image-container">
                    <img src="<?= SITE_URL ?>/Images/fres groceries.jpg" alt="Fresh Groceries" class="hero-image">
                    <div class="hero-image-overlay"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Kategori Produk Kami</h2>
        <p class="text-muted">Jelajahi berbagai kategori produk berkualitas untuk kebutuhan sehari-hari Anda</p>
    </div>
    
    <div class="row g-4">
        <?php
        $categoryImages = [
            'electronics' => ['Elektronik.jpg', 'Electronics', 'Latest gadgets and electronic devices for your modern lifestyle.'],
            'cosmetics' => ['kosmetik.jpg', 'Cosmetics', 'Natural and organic skincare products for your daily beauty routine.'],
            'sports' => ['olahraga.jpg', 'Sports', 'High-quality sports equipment and accessories for your active lifestyle.'],
            'food-snacks' => ['sembako.jpg', 'Daily Products', 'From farm-fresh milk to artisanal cheeses and creamy yoghurts.'],
            'health-medicine' => ['Obat.jpg', 'Medicines', 'Trusted pharmaceutical products for your health and wellness needs.'],
            'vegetables' => ['sayuran.jpg', 'Vegetables', 'Fresh, organic vegetables sourced directly from local farmers.']
        ];
        
        foreach ($categories as $category):
            $slug = $category['slug'];
            $imageData = $categoryImages[$slug] ?? ['placeholder.jpg', $category['name'], $category['description']];
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm category-card" style="transition: transform 0.3s;">
                <div class="position-relative overflow-hidden" style="height: 200px;">
                    <img src="<?= SITE_URL ?>/Images/<?= $imageData[0] ?>" alt="<?= htmlspecialchars($category['name']) ?>" class="w-100 h-100" style="object-fit: cover;">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.7));"></div>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold"><?= htmlspecialchars($category['name']) ?></h5>
                    <p class="card-text text-muted small"><?= htmlspecialchars($category['description'] ?? $imageData[2]) ?></p>
                    <a href="<?= SITE_URL ?>/category.php?slug=<?= htmlspecialchars($category['slug']) ?>" class="btn btn-primary btn-sm px-4">
                        View Products
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Produk Unggulan</h2>
            <p class="text-muted">Produk terlaris dan favorit pelanggan kami</p>
        </div>
        
        <div class="row g-3">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                <div class="card h-100 border-0 shadow-sm product-card">
                    <?php if ($product['sale_price']): ?>
                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                    <?php endif; ?>
                    
                    <div class="position-relative">
                        <img src="<?= getProductImage($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="card-img-top" style="height: 150px; object-fit: cover;">
                        
                        <div class="position-absolute top-0 end-0 m-2">
                            <button class="btn btn-light btn-sm wishlist-btn" data-id="<?= $product['id'] ?>" onclick="toggleWishlist(<?= $product['id'] ?>)">
                                <i class="<?= isInWishlist($product['id']) ? 'fas' : 'far' ?> fa-heart text-danger"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="card-body p-2">
                        <h6 class="card-title mb-1 text-truncate" title="<?= htmlspecialchars($product['name']) ?>">
                            <?= htmlspecialchars($product['name']) ?>
                        </h6>
                        
                        <div class="mb-1">
                            <?php if ($product['sale_price']): ?>
                            <span class="text-danger fw-bold"><?= formatRupiah($product['sale_price']) ?></span>
                            <small class="text-muted text-decoration-line-through"><?= formatRupiah($product['price']) ?></small>
                            <?php else: ?>
                            <span class="fw-bold text-primary"><?= formatRupiah($product['price']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="small mb-2">
                            <?php 
                            $rating = getProductRating($product['id']);
                            echo renderStars($rating ?: 4.5);
                            ?>
                        </div>
                        
                        <div class="small text-muted mb-2">
                            Stok: <?= $product['stock_quantity'] ?>
                        </div>
                        
                        <div class="d-grid gap-1">
                            <button onclick="addToCart(<?= $product['id'] ?>)" class="btn btn-primary btn-sm" <?= $product['stock_quantity'] <= 0 ? 'disabled' : '' ?>>
                                <i class="fas fa-cart-plus me-1"></i>Tambah
                            </button>
                            <a href="<?= SITE_URL ?>/product.php?slug=<?= htmlspecialchars($product['slug']) ?>" class="btn btn-outline-secondary btn-sm">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= SITE_URL ?>/products.php" class="btn btn-outline-primary px-5">
                Lihat Semua Produk <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Features Section - Clean Professional Design -->
<section class="py-5" style="background: #fff; border-top: 1px solid #f0f0f0; border-bottom: 1px solid #f0f0f0;">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center">
            <div class="col-6 col-md-3 py-3">
                <div class="d-flex flex-column align-items-center">
                    <div style="width: 56px; height: 56px; border: 2px solid #0066ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0066ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                    </div>
                    <h6 style="font-size: 14px; font-weight: 600; color: #1a1a2e; margin-bottom: 4px;">Pengiriman Cepat</h6>
                    <p style="font-size: 12px; color: #6c757d; margin: 0; line-height: 1.4;">Gratis ongkir min. Rp100.000</p>
                </div>
            </div>
            <div class="col-6 col-md-3 py-3">
                <div class="d-flex flex-column align-items-center">
                    <div style="width: 56px; height: 56px; border: 2px solid #00a86b; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#00a86b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <h6 style="font-size: 14px; font-weight: 600; color: #1a1a2e; margin-bottom: 4px;">Pembayaran Aman</h6>
                    <p style="font-size: 12px; color: #6c757d; margin: 0; line-height: 1.4;">100% aman dengan enkripsi SSL</p>
                </div>
            </div>
            <div class="col-6 col-md-3 py-3">
                <div class="d-flex flex-column align-items-center">
                    <div style="width: 56px; height: 56px; border: 2px solid #ff9500; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ff9500" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="7"></circle>
                            <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                        </svg>
                    </div>
                    <h6 style="font-size: 14px; font-weight: 600; color: #1a1a2e; margin-bottom: 4px;">Kualitas Terjamin</h6>
                    <p style="font-size: 12px; color: #6c757d; margin: 0; line-height: 1.4;">Produk dari supplier terpercaya</p>
                </div>
            </div>
            <div class="col-6 col-md-3 py-3">
                <div class="d-flex flex-column align-items-center">
                    <div style="width: 56px; height: 56px; border: 2px solid #7c3aed; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            <path d="M2 8c0-2.2.7-4.3 2-6"></path>
                            <path d="M22 8a10 10 0 0 0-2-6"></path>
                        </svg>
                    </div>
                    <h6 style="font-size: 14px; font-weight: 600; color: #1a1a2e; margin-bottom: 4px;">Layanan 24/7</h6>
                    <p style="font-size: 12px; color: #6c757d; margin: 0; line-height: 1.4;">Tim support siap membantu</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Amazon-Style Product Card Styles */
.product-card {
    border-radius: 4px !important;
    overflow: hidden;
    transition: all 0.2s ease;
    background: #ffffff;
    border: 1px solid var(--amazon-border-light, #e7e7e7) !important;
}

.product-card:hover {
    box-shadow: 0 4px 12px rgba(15,17,17,0.15) !important;
    transform: translateY(-1px);
    border-color: #AAA !important;
}

/* Sale Badge - Amazon Style */
.product-card .badge.bg-danger {
    background: #CC0C39 !important;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 6px 10px;
    border-radius: 2px;
    z-index: 10;
}

/* Product Image Container */
.product-card .card-img-top {
    height: 180px !important;
    object-fit: contain;
    background: #fff;
    padding: 10px;
    transition: transform 0.3s ease;
}

.product-card:hover .card-img-top {
    transform: scale(1.02);
}

/* Wishlist Button */
.product-card .wishlist-btn {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 50%;
    background: rgba(255,255,255,0.95);
    border: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.product-card .wishlist-btn:hover {
    background: #fff;
    transform: scale(1.1);
}

/* Card Body */
.product-card .card-body {
    padding: 12px !important;
}

/* Product Title */
.product-card .card-title {
    font-size: 14px;
    font-weight: 400;
    color: #0F1111;
    margin-bottom: 6px !important;
    line-height: 1.3;
    min-height: 36px;
}

/* Price Styling - Amazon Style */
.product-card .text-danger.fw-bold {
    color: #B12704 !important;
    font-size: 18px;
    font-weight: 400;
}

.product-card .text-primary.fw-bold {
    color: #0F1111 !important;
    font-size: 18px;
    font-weight: 400;
}

.product-card .text-decoration-line-through {
    font-size: 12px;
    color: #565959 !important;
    margin-left: 4px;
}

/* Stock Badge */
.product-card .text-muted.small {
    font-size: 12px;
    color: #565959 !important;
}

/* Add to Cart Button - Amazon Style */
.product-card .btn-primary {
    background: var(--accent-yellow, #FF9900) !important;
    border: 1px solid #BD7A00 !important;
    color: #0F1111 !important;
    font-weight: 400;
    font-size: 13px;
    padding: 6px 12px;
    border-radius: 8px;
    transition: all 0.15s ease;
}

.product-card .btn-primary:hover {
    background: var(--accent-yellow-light, #F3A847) !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(213, 217, 217, .5);
}

/* Detail Button */
.product-card .btn-outline-secondary {
    border: 1px solid #D5D9D9 !important;
    color: #0F1111 !important;
    font-weight: 400;
    font-size: 13px;
    padding: 6px 12px;
    border-radius: 8px;
    transition: all 0.15s ease;
    background: #fff;
}

.product-card .btn-outline-secondary:hover {
    background: #F7F8F8 !important;
    border-color: #AAA !important;
    color: #0F1111 !important;
}

/* Star Rating */
.product-card .small.mb-2 {
    color: #FFA41C;
}

/* Category Card Hover */
.category-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* View All Button - Amazon Style */
.btn-outline-primary {
    border: 1px solid #D5D9D9;
    background: #fff;
    color: #0F1111;
    font-weight: 400;
    border-radius: 8px;
    padding: 10px 24px;
    transition: all 0.15s ease;
}

.btn-outline-primary:hover {
    background: #F7F8F8;
    border-color: #AAA;
    color: #0F1111;
    box-shadow: 0 2px 5px rgba(213, 217, 217, .5);
}
</style>

<?php include 'includes/footer.php'; ?>
