<?php
/**
 * Product Detail Page
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');

if (empty($slug)) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

$product = getProductBySlug($slug);

if (!$product) {
    header('Location: ' . SITE_URL . '/index.php');
    exit;
}

// Get product reviews
$reviews = getProductReviews($product['id']);
$rating = getProductRating($product['id']);

// Get related products
$db = getDB();
$stmt = $db->prepare("
    SELECT * FROM products 
    WHERE category_id = ? AND id != ? AND status = 'active' 
    ORDER BY RAND() 
    LIMIT 4
");
$stmt->execute([$product['category_id'], $product['id']]);
$relatedProducts = $stmt->fetchAll();

$pageTitle = $product['name'];

include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/category.php?slug=<?= htmlspecialchars($product['category_name'] ?? 'products') ?>"><?= htmlspecialchars($product['category_name'] ?? 'Products') ?></a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>
    
    <div class="row g-5">
        <!-- Product Images -->
        <div class="col-lg-5">
            <div class="position-sticky" style="top: 100px;">
                <?php if ($product['sale_price']): ?>
                <span class="badge bg-danger position-absolute top-0 start-0 m-3 fs-6 z-1">
                    -<?= round((1 - $product['sale_price'] / $product['price']) * 100) ?>%
                </span>
                <?php endif; ?>
                
                <img src="<?= getProductImage($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid rounded-4 shadow-sm w-100" style="max-height: 500px; object-fit: cover;">
                
                <!-- Wishlist Button -->
                <button class="btn btn-light position-absolute top-0 end-0 m-3 rounded-circle wishlist-btn" 
                        data-id="<?= $product['id'] ?>" onclick="toggleWishlist(<?= $product['id'] ?>)">
                    <i class="<?= isInWishlist($product['id']) ? 'fas' : 'far' ?> fa-heart text-danger"></i>
                </button>
            </div>
        </div>
        
        <!-- Product Info -->
        <div class="col-lg-7">
            <h1 class="h2 mb-3"><?= htmlspecialchars($product['name']) ?></h1>
            
            <!-- Rating -->
            <div class="mb-3">
                <?= renderStars($rating ?: 4.5) ?>
                <span class="ms-2 text-muted">(<?= count($reviews) ?> ulasan)</span>
            </div>
            
            <!-- Price -->
            <div class="mb-4">
                <?php if ($product['sale_price']): ?>
                <span class="h3 text-danger fw-bold"><?= formatRupiah($product['sale_price']) ?></span>
                <span class="h5 text-muted text-decoration-line-through ms-2"><?= formatRupiah($product['price']) ?></span>
                <?php else: ?>
                <span class="h3 text-primary fw-bold"><?= formatRupiah($product['price']) ?></span>
                <?php endif; ?>
            </div>
            
            <!-- Short Description -->
            <?php if ($product['short_description']): ?>
            <p class="lead text-muted mb-4"><?= htmlspecialchars($product['short_description']) ?></p>
            <?php endif; ?>
            
            <!-- Stock Status -->
            <div class="mb-4">
                <?php if ($product['stock_quantity'] > 10): ?>
                <span class="badge bg-success fs-6"><i class="fas fa-check me-1"></i>Stok Tersedia (<?= $product['stock_quantity'] ?>)</span>
                <?php elseif ($product['stock_quantity'] > 0): ?>
                <span class="badge bg-warning fs-6"><i class="fas fa-exclamation-triangle me-1"></i>Stok Terbatas (<?= $product['stock_quantity'] ?>)</span>
                <?php else: ?>
                <span class="badge bg-danger fs-6"><i class="fas fa-times me-1"></i>Stok Habis</span>
                <?php endif; ?>
            </div>
            
            <!-- Quantity & Add to Cart -->
            <?php if ($product['stock_quantity'] > 0): ?>
            <div class="row g-3 mb-4">
                <div class="col-auto">
                    <label class="form-label small text-muted">Jumlah</label>
                    <div class="input-group" style="max-width: 150px;">
                        <button class="btn btn-outline-secondary" type="button" onclick="changeQty(-1)">-</button>
                        <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="<?= $product['stock_quantity'] ?>">
                        <button class="btn btn-outline-secondary" type="button" onclick="changeQty(1)">+</button>
                    </div>
                </div>
                <div class="col">
                    <label class="form-label small text-muted">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button onclick="addToCart(<?= $product['id'] ?>, document.getElementById('quantity').value)" class="btn btn-primary btn-lg flex-grow-1">
                            <i class="fas fa-cart-plus me-2"></i>Tambah Keranjang
                        </button>
                        <button onclick="buyNow(<?= $product['id'] ?>)" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-bolt me-1"></i>Beli
                        </button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Product Info Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="border rounded-3 p-3 text-center">
                        <i class="fas fa-truck text-primary mb-2"></i>
                        <div class="small">Gratis Ongkir</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded-3 p-3 text-center">
                        <i class="fas fa-shield-alt text-success mb-2"></i>
                        <div class="small">Garansi Resmi</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded-3 p-3 text-center">
                        <i class="fas fa-undo text-warning mb-2"></i>
                        <div class="small">7 Hari Retur</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded-3 p-3 text-center">
                        <i class="fas fa-headset text-info mb-2"></i>
                        <div class="small">Support 24/7</div>
                    </div>
                </div>
            </div>
            
            <!-- SKU & Category -->
            <div class="small text-muted">
                <?php if ($product['sku']): ?>
                <div>SKU: <?= htmlspecialchars($product['sku']) ?></div>
                <?php endif; ?>
                <div>Kategori: <a href="<?= SITE_URL ?>/category.php?slug=<?= htmlspecialchars(generateSlug($product['category_name'] ?? 'products')) ?>"><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></a></div>
            </div>
        </div>
    </div>
    
    <!-- Professional Tabs: Description & Reviews -->
    <div class="mt-5">
        <style>
            /* Professional Tabs Styling */
            .product-tabs {
                border: none;
                gap: 8px;
                background: #f8fafc;
                padding: 8px;
                border-radius: 16px;
                display: inline-flex;
            }
            
            .product-tabs .nav-link {
                border: none;
                border-radius: 12px;
                padding: 12px 24px;
                font-weight: 600;
                color: #64748b;
                background: transparent;
                transition: all 0.2s ease;
            }
            
            .product-tabs .nav-link:hover {
                color: #1e40af;
                background: rgba(59, 130, 246, 0.1);
            }
            
            .product-tabs .nav-link.active {
                background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
                color: #ffffff;
                box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            }
            
            .tab-card {
                background: #ffffff;
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                padding: 32px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            }
            
            .description-content {
                color: #374151;
                font-size: 1rem;
                line-height: 1.8;
            }
            
            .description-content h4 {
                color: #1e293b;
                font-weight: 700;
                margin-bottom: 16px;
            }
            
            /* Review Card */
            .review-card {
                background: #f8fafc;
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                padding: 24px;
                margin-bottom: 16px;
                transition: all 0.2s ease;
            }
            
            .review-card:hover {
                border-color: #3b82f6;
                box-shadow: 0 4px 15px rgba(59, 130, 246, 0.1);
            }
            
            .reviewer-avatar {
                width: 48px;
                height: 48px;
                border-radius: 50%;
                background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 1.1rem;
            }
            
            .verified-badge {
                background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
                color: #fff;
                padding: 4px 10px;
                border-radius: 20px;
                font-size: 0.7rem;
                font-weight: 600;
            }
            
            .review-rating {
                color: #fbbf24;
                font-size: 0.9rem;
            }
            
            .empty-reviews {
                text-align: center;
                padding: 60px 20px;
            }
            
            .empty-reviews-icon {
                width: 80px;
                height: 80px;
                border-radius: 50%;
                background: rgba(59, 130, 246, 0.1);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 20px;
                color: #3b82f6;
                font-size: 2rem;
            }
            
            /* Related Products Section */
            .related-section {
                margin-top: 60px;
            }
            
            .section-header {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 24px;
            }
            
            .section-title {
                font-size: 1.5rem;
                font-weight: 700;
                color: #1e293b;
                margin: 0;
            }
            
            .section-line {
                flex: 1;
                height: 2px;
                background: linear-gradient(90deg, #e5e7eb 0%, transparent 100%);
            }
            
            .related-card {
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                overflow: hidden;
                transition: all 0.3s ease;
                background: #fff;
            }
            
            .related-card:hover {
                border-color: #3b82f6;
                transform: translateY(-5px);
                box-shadow: 0 15px 30px rgba(30, 64, 175, 0.15);
            }
            
            .related-card img {
                height: 180px;
                object-fit: cover;
                transition: transform 0.3s ease;
            }
            
            .related-card:hover img {
                transform: scale(1.05);
            }
            
            .related-card .card-body {
                padding: 16px;
            }
            
            .related-card .card-title {
                font-size: 0.95rem;
                font-weight: 600;
                color: #1e293b;
                margin-bottom: 8px;
            }
            
            .related-card .card-title a {
                color: inherit;
                text-decoration: none;
            }
            
            .related-card .price {
                font-size: 1.1rem;
                font-weight: 700;
                color: #1e40af;
            }
        </style>
        
        <ul class="nav product-tabs" id="productTabs">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#description">Deskripsi</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">Ulasan (<?= count($reviews) ?>)</button>
            </li>
        </ul>
        
        <div class="tab-content py-4">
            <!-- Description Tab -->
            <div class="tab-pane fade show active" id="description">
                <div class="tab-card">
                    <?php if ($product['description']): ?>
                    <div class="description-content">
                        <h4>Tentang Produk Ini</h4>
                        <?= nl2br(htmlspecialchars($product['description'])) ?>
                    </div>
                    <?php else: ?>
                    <div class="empty-reviews">
                        <div class="empty-reviews-icon"><i class="fas fa-file-alt"></i></div>
                        <h5 style="color: #1e293b; font-weight: 600;">Deskripsi Belum Tersedia</h5>
                        <p style="color: #64748b; margin: 0;">Informasi detail tentang produk ini akan segera ditambahkan.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Reviews Tab -->
            <div class="tab-pane fade" id="reviews">
                <div class="tab-card">
                    <?php if (empty($reviews)): ?>
                    <div class="empty-reviews">
                        <div class="empty-reviews-icon"><i class="fas fa-comments"></i></div>
                        <h5 style="color: #1e293b; font-weight: 600;">Belum Ada Ulasan</h5>
                        <p style="color: #64748b; margin-bottom: 20px;">Jadilah yang pertama mengulas produk ini!</p>
                        <a href="#" class="btn btn-outline-primary" style="border-radius: 12px; padding: 10px 24px; font-weight: 600;">
                            Tulis Ulasan
                        </a>
                    </div>
                    <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="d-flex gap-3">
                            <div class="reviewer-avatar">
                                <?= strtoupper(substr($review['first_name'], 0, 1)) ?>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <strong style="color: #1e293b;"><?= htmlspecialchars($review['first_name'] . ' ' . $review['last_name']) ?></strong>
                                        <?php if ($review['verified_purchase']): ?>
                                        <span class="verified-badge ms-2">✓ Terverifikasi</span>
                                        <?php endif; ?>
                                    </div>
                                    <small style="color: #94a3b8;"><?= date('d M Y', strtotime($review['created_at'])) ?></small>
                                </div>
                                <div class="review-rating mb-2"><?= renderStars($review['rating']) ?></div>
                                <?php if ($review['title']): ?>
                                <h6 style="color: #1e293b; font-weight: 600; margin-bottom: 8px;"><?= htmlspecialchars($review['title']) ?></h6>
                                <?php endif; ?>
                                <p style="color: #4b5563; margin: 0; line-height: 1.6;"><?= nl2br(htmlspecialchars($review['review_text'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="related-section">
        <div class="section-header">
            <h4 class="section-title">Produk Terkait</h4>
            <div class="section-line"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($relatedProducts as $related): ?>
            <div class="col-6 col-md-3">
                <div class="card h-100 related-card">
                    <a href="<?= SITE_URL ?>/product.php?slug=<?= htmlspecialchars($related['slug']) ?>">
                        <img src="<?= getProductImage($related['image']) ?>" alt="<?= htmlspecialchars($related['name']) ?>" class="card-img-top">
                    </a>
                    <div class="card-body">
                        <h6 class="card-title text-truncate">
                            <a href="<?= SITE_URL ?>/product.php?slug=<?= htmlspecialchars($related['slug']) ?>">
                                <?= htmlspecialchars($related['name']) ?>
                            </a>
                        </h6>
                        <div class="price"><?= formatRupiah($related['sale_price'] ?? $related['price']) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function changeQty(change) {
    const input = document.getElementById('quantity');
    let newVal = parseInt(input.value) + change;
    const max = parseInt(input.max);
    
    if (newVal < 1) newVal = 1;
    if (newVal > max) newVal = max;
    
    input.value = newVal;
}

function buyNow(productId) {
    const qty = document.getElementById('quantity').value;
    addToCart(productId, qty);
    setTimeout(() => {
        window.location.href = SITE_URL + '/checkout.php';
    }, 500);
}
</script>

<?php include 'includes/footer.php'; ?>
