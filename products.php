<?php
/**
 * Products Listing Page
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

$db = getDB();

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Filters
$search = sanitize($_GET['search'] ?? '');
$categorySlug = sanitize($_GET['category'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'newest');
$minPrice = intval($_GET['min_price'] ?? 0);
$maxPrice = intval($_GET['max_price'] ?? 0);

$where = ["p.status = 'active'"];
$params = [];

if ($search) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($categorySlug) {
    $where[] = "c.slug = ?";
    $params[] = $categorySlug;
}

if ($minPrice > 0) {
    $where[] = "COALESCE(p.sale_price, p.price) >= ?";
    $params[] = $minPrice;
}

if ($maxPrice > 0) {
    $where[] = "COALESCE(p.sale_price, p.price) <= ?";
    $params[] = $maxPrice;
}

$whereClause = implode(' AND ', $where);

// Sorting
$orderBy = "p.created_at DESC";
if ($sort === 'price_low') $orderBy = "COALESCE(p.sale_price, p.price) ASC";
elseif ($sort === 'price_high') $orderBy = "COALESCE(p.sale_price, p.price) DESC";
elseif ($sort === 'popular') $orderBy = "p.sold_count DESC";
elseif ($sort === 'name') $orderBy = "p.name ASC";

// Get total count
$stmt = $db->prepare("SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereClause");
$stmt->execute($params);
$totalProducts = $stmt->fetchColumn();
$totalPages = ceil($totalProducts / $limit);

// Get products
$stmt = $db->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE $whereClause 
    ORDER BY $orderBy 
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$categories = getCategories();

$pageTitle = $search ? "Hasil Pencarian: $search" : 'Semua Produk';

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <?php if ($search): ?>
                        <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                        <?php endif; ?>
                        
                        <!-- Categories -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Kategori</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="category" value="" id="catAll" <?= !$categorySlug ? 'checked' : '' ?>>
                                <label class="form-check-label" for="catAll">Semua Kategori</label>
                            </div>
                            <?php foreach ($categories as $cat): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="category" value="<?= htmlspecialchars($cat['slug']) ?>" id="cat<?= $cat['id'] ?>" <?= $categorySlug === $cat['slug'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="cat<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Harga</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="<?= $minPrice ?: '' ?>">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="<?= $maxPrice ?: '' ?>">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i>Terapkan Filter
                        </button>
                        
                        <?php if ($categorySlug || $minPrice || $maxPrice): ?>
                        <a href="<?= SITE_URL ?>/products.php<?= $search ? '?search=' . urlencode($search) : '' ?>" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="fas fa-times me-2"></i>Reset Filter
                        </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Products -->
        <div class="col-lg-9">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1"><?= htmlspecialchars($pageTitle) ?></h4>
                    <small class="text-muted"><?= number_format($totalProducts) ?> produk ditemukan</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted d-none d-md-inline">Urutkan:</span>
                    <select class="form-select form-select-sm" style="width: auto;" onchange="updateSort(this.value)">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Terpopuler</option>
                        <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nama A-Z</option>
                    </select>
                </div>
            </div>
            
            <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h4>Produk Tidak Ditemukan</h4>
                <p class="text-muted">Coba ubah filter atau kata kunci pencarian Anda</p>
            </div>
            <?php else: ?>
            
            <!-- Products Grid -->
            <div class="row g-3">
                <?php foreach ($products as $product): 
                    $originalPrice = $product['price'];
                    $salePrice = $product['sale_price'];
                    $discount = $salePrice ? round((($originalPrice - $salePrice) / $originalPrice) * 100) : 0;
                ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card-new">
                        <a href="<?= SITE_URL ?>/product.php?slug=<?= htmlspecialchars($product['slug']) ?>" class="product-image-wrapper">
                            <?php if ($discount > 0): ?>
                            <span class="discount-badge"><?= $discount ?>%</span>
                            <?php endif; ?>
                            <img src="<?= getProductImage($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image" loading="lazy">
                            <button type="button" class="wishlist-btn-new" onclick="event.preventDefault(); toggleWishlist(<?= $product['id'] ?>)">
                                <i class="<?= isInWishlist($product['id']) ? 'fas' : 'far' ?> fa-heart"></i>
                            </button>
                        </a>
                        <div class="product-info">
                            <a href="<?= SITE_URL ?>/product.php?slug=<?= htmlspecialchars($product['slug']) ?>" class="product-name">
                                <?= htmlspecialchars($product['name']) ?>
                            </a>
                            <div class="product-price">
                                <?php if ($salePrice): ?>
                                <span class="current-price"><?= formatRupiah($salePrice) ?></span>
                                <span class="original-price"><?= formatRupiah($originalPrice) ?></span>
                                <?php else: ?>
                                <span class="current-price"><?= formatRupiah($originalPrice) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="product-meta">
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <span><?= number_format(getProductRating($product['id']) ?: 4.5, 1) ?></span>
                                </div>
                                <span class="sold"><?= $product['sold_count'] ?? rand(10, 500) ?> terjual</span>
                            </div>
                            <div class="product-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Jakarta</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                    
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
            
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function updateSort(value) {
    const url = new URL(window.location);
    url.searchParams.set('sort', value);
    window.location = url;
}
</script>

<style>
/* ===== TOKOPEDIA-STYLE PRODUCT CARDS ===== */
.product-card-new {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.2s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 1px 6px 0 rgba(49, 53, 59, 0.12);
}

.product-card-new:hover {
    box-shadow: 0 8px 24px rgba(49, 53, 59, 0.16);
    transform: translateY(-2px);
}

/* Image Wrapper */
.product-image-wrapper {
    position: relative;
    display: block;
    background: #fff;
    padding-top: 100%; /* 1:1 Aspect Ratio */
}

.product-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card-new:hover .product-image {
    transform: scale(1.05);
}

/* Discount Badge */
.discount-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #ff5722;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 6px;
    border-radius: 4px;
    z-index: 2;
}

/* Wishlist Button */
.wishlist-btn-new {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.wishlist-btn-new:hover {
    background: #fff;
    transform: scale(1.1);
}

.wishlist-btn-new i {
    color: #ff5722;
    font-size: 14px;
}

/* Product Info */
.product-info {
    padding: 12px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-name {
    font-size: 13px;
    font-weight: 400;
    color: #212121;
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
    margin-bottom: 8px;
    min-height: 36px;
}

.product-name:hover {
    color: #03ac0e;
}

/* Price */
.product-price {
    margin-bottom: 8px;
}

.current-price {
    font-size: 16px;
    font-weight: 700;
    color: #212121;
    display: block;
}

.original-price {
    font-size: 12px;
    color: #bdbdbd;
    text-decoration: line-through;
    margin-left: 0;
    display: block;
    margin-top: 2px;
}

/* Meta Info (Rating + Sold) */
.product-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #6d7588;
    margin-bottom: 6px;
    flex-wrap: wrap;
}

.rating {
    display: flex;
    align-items: center;
    gap: 2px;
}

.rating i {
    color: #ffc400;
    font-size: 11px;
}

.rating span {
    color: #6d7588;
}

.sold {
    color: #6d7588;
}

/* Location */
.product-location {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    color: #6d7588;
    margin-top: auto;
}

.product-location i {
    font-size: 10px;
}

/* ===== FILTER SIDEBAR ===== */
.card.border-0.shadow-sm {
    border-radius: 8px !important;
    box-shadow: 0 1px 6px 0 rgba(49, 53, 59, 0.12) !important;
    border: none !important;
}

.card-header.bg-white {
    background: #fff !important;
    border-bottom: 1px solid #e5e7eb;
    padding: 16px;
}

.card-header h5 {
    font-size: 14px;
    font-weight: 700;
    color: #212121;
    margin: 0;
}

.card-body {
    padding: 16px;
}

.card-body h6 {
    font-size: 13px;
    font-weight: 600;
    color: #212121;
}

/* Filter Form */
.form-check-label {
    font-size: 13px;
    color: #6d7588;
}

.form-check-input:checked {
    background-color: #03ac0e;
    border-color: #03ac0e;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    font-size: 13px;
    padding: 8px 12px;
}

.form-control:focus {
    border-color: #03ac0e;
    box-shadow: 0 0 0 2px rgba(3, 172, 14, 0.1);
}

/* Filter Button */
.card-body .btn-primary {
    background: #03ac0e !important;
    border: none !important;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    padding: 12px;
}

.card-body .btn-primary:hover {
    background: #029a0c !important;
}

.card-body .btn-outline-secondary {
    border-color: #e5e7eb;
    color: #6d7588;
    border-radius: 8px;
    font-size: 13px;
}

/* ===== PAGE HEADER ===== */
.col-lg-9 > .d-flex.justify-content-between h4 {
    font-size: 20px;
    font-weight: 700;
    color: #212121;
    margin: 0;
}

.col-lg-9 > .d-flex.justify-content-between small {
    font-size: 13px;
    color: #6d7588;
}

/* Sort Select */
.form-select {
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    padding: 8px 32px 8px 12px;
    font-size: 13px;
    color: #212121;
}

.form-select:focus {
    border-color: #03ac0e;
    box-shadow: 0 0 0 2px rgba(3, 172, 14, 0.1);
}

/* ===== PAGINATION ===== */
.pagination {
    gap: 4px;
}

.pagination .page-link {
    border: 1px solid #e5e7eb;
    color: #212121;
    padding: 8px 14px;
    border-radius: 8px !important;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.pagination .page-item.active .page-link {
    background: #03ac0e;
    border-color: #03ac0e;
    color: #fff;
}

.pagination .page-link:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
    color: #212121;
}

.pagination .page-item.disabled .page-link {
    background: #f9fafb;
    color: #bdbdbd;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .product-info {
        padding: 10px;
    }
    
    .product-name {
        font-size: 12px;
        min-height: 32px;
    }
    
    .current-price {
        font-size: 14px;
    }
    
    .product-meta {
        font-size: 11px;
    }
    
    .col-lg-9 > .d-flex.justify-content-between h4 {
        font-size: 16px;
    }
}

/* ===== EMPTY STATE ===== */
.text-center.py-5 i {
    color: #bdbdbd;
}

.text-center.py-5 h4 {
    color: #212121;
    font-weight: 600;
}

.text-center.py-5 p {
    color: #6d7588;
}
</style>

<?php include 'includes/footer.php'; ?>
