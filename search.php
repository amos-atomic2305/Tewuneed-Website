<?php
/**
 * Search Results Page
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

$db = getDB();

// Get search query
$query = sanitize($_GET['q'] ?? '');

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Filters
$categorySlug = sanitize($_GET['category'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'relevance');
$minPrice = intval($_GET['min_price'] ?? 0);
$maxPrice = intval($_GET['max_price'] ?? 0);

$where = ["p.status = 'active'"];
$params = [];

if ($query) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ? OR p.sku LIKE ?)";
    $params[] = "%$query%";
    $params[] = "%$query%";
    $params[] = "%$query%";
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
$orderBy = "p.sold_count DESC, p.created_at DESC"; // Relevance default
if ($sort === 'newest') $orderBy = "p.created_at DESC";
elseif ($sort === 'price_low') $orderBy = "COALESCE(p.sale_price, p.price) ASC";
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

$pageTitle = $query ? "Hasil Pencarian: $query" : 'Pencarian Produk';

include 'includes/header.php';
?>

<style>
/* Search Page Styles */
.search-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    padding: 30px 0;
    border-bottom: 1px solid #e9ecef;
    margin-bottom: 30px;
}

.search-query-display {
    font-size: 1.5rem;
    font-weight: 700;
    color: #212529;
    margin-bottom: 5px;
}

.search-query-display .highlight {
    color: #1a237e;
    background: linear-gradient(135deg, rgba(255, 179, 0, 0.2) 0%, rgba(255, 143, 0, 0.2) 100%);
    padding: 2px 8px;
    border-radius: 4px;
}

.search-result-count {
    color: #6c757d;
    font-size: 0.95rem;
}

/* Filter Sidebar */
.filter-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    border: 1px solid #e9ecef;
    overflow: hidden;
}

.filter-card-header {
    background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
    color: #fff;
    padding: 16px 20px;
    font-weight: 600;
    font-size: 15px;
}

.filter-card-header i {
    margin-right: 8px;
}

.filter-card-body {
    padding: 20px;
}

.filter-section {
    margin-bottom: 24px;
}

.filter-section:last-child {
    margin-bottom: 0;
}

.filter-section-title {
    font-size: 13px;
    font-weight: 700;
    color: #212529;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-section-title i {
    color: #1a237e;
    font-size: 14px;
}

/* Category Filter */
.category-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.category-item {
    display: flex;
    align-items: center;
}

.category-item input[type="radio"] {
    appearance: none;
    width: 18px;
    height: 18px;
    border: 2px solid #dee2e6;
    border-radius: 50%;
    margin-right: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
}

.category-item input[type="radio"]:checked {
    border-color: #1a237e;
    background: #1a237e;
}

.category-item input[type="radio"]:checked::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 6px;
    height: 6px;
    background: #fff;
    border-radius: 50%;
}

.category-item label {
    font-size: 14px;
    color: #495057;
    cursor: pointer;
    transition: color 0.2s ease;
}

.category-item:hover label {
    color: #1a237e;
}

/* Price Range */
.price-range-inputs {
    display: flex;
    gap: 10px;
    align-items: center;
}

.price-input {
    flex: 1;
}

.price-input input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s ease;
}

.price-input input:focus {
    outline: none;
    border-color: #1a237e;
    box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
}

.price-separator {
    color: #adb5bd;
    font-weight: 500;
}

/* Filter Buttons */
.filter-btn-apply {
    width: 100%;
    padding: 12px 20px;
    background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
    border: none;
    border-radius: 8px;
    color: #fff;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 20px;
}

.filter-btn-apply:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(26, 35, 126, 0.3);
}

.filter-btn-reset {
    width: 100%;
    padding: 10px 20px;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    color: #6c757d;
    font-weight: 500;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 10px;
    text-decoration: none;
    display: block;
    text-align: center;
}

.filter-btn-reset:hover {
    background: #f8f9fa;
    color: #495057;
    border-color: #dee2e6;
}

/* Sort Dropdown */
.sort-container {
    display: flex;
    align-items: center;
    gap: 12px;
}

.sort-label {
    font-size: 14px;
    color: #6c757d;
    white-space: nowrap;
}

.sort-select {
    padding: 10px 36px 10px 16px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    color: #212529;
    background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23495057' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E") no-repeat right 12px center;
    appearance: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.sort-select:focus {
    outline: none;
    border-color: #1a237e;
    box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
}

/* Product Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

@media (max-width: 1200px) {
    .products-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
}

/* Product Card */
.product-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #f0f0f0;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.1);
    border-color: transparent;
}

.product-card-image {
    position: relative;
    padding-top: 100%;
    background: #f8f9fa;
    overflow: hidden;
}

.product-card-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-card-image img {
    transform: scale(1.05);
}

.product-discount-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: linear-gradient(135deg, #ff5722 0%, #f4511e 100%);
    color: #fff;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    z-index: 2;
}

.product-wishlist-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 36px;
    height: 36px;
    background: rgba(255,255,255,0.95);
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.product-wishlist-btn:hover {
    transform: scale(1.1);
    background: #fff;
}

.product-wishlist-btn i {
    color: #ff5722;
    font-size: 16px;
}

.product-card-body {
    padding: 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-card-title {
    font-size: 14px;
    font-weight: 500;
    color: #212529;
    text-decoration: none;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
    margin-bottom: 10px;
    transition: color 0.2s ease;
}

.product-card-title:hover {
    color: #1a237e;
}

.product-card-price {
    margin-bottom: 10px;
}

.product-price-current {
    font-size: 18px;
    font-weight: 700;
    color: #1a237e;
    display: block;
}

.product-price-original {
    font-size: 13px;
    color: #adb5bd;
    text-decoration: line-through;
    margin-top: 2px;
}

.product-card-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 12px;
    color: #6c757d;
    margin-top: auto;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 4px;
}

.product-rating i {
    color: #ffc107;
    font-size: 11px;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-state-icon {
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
}

.empty-state-icon i {
    font-size: 48px;
    color: #adb5bd;
}

.empty-state-title {
    font-size: 20px;
    font-weight: 700;
    color: #212529;
    margin-bottom: 8px;
}

.empty-state-text {
    font-size: 15px;
    color: #6c757d;
    margin-bottom: 24px;
}

.empty-state-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.empty-state-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(26, 35, 126, 0.3);
    color: #fff;
}

/* Pagination */
.pagination-container {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

.pagination {
    display: flex;
    gap: 6px;
    list-style: none;
    margin: 0;
    padding: 0;
}

.pagination .page-item .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    background: #fff;
    color: #495057;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}

.pagination .page-item .page-link:hover {
    background: #f8f9fa;
    border-color: #1a237e;
    color: #1a237e;
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
    border-color: #1a237e;
    color: #fff;
}

.pagination .page-item.disabled .page-link {
    background: #f8f9fa;
    color: #adb5bd;
    cursor: not-allowed;
}
</style>

<!-- Search Header -->
<div class="search-header">
    <div class="container">
        <?php if ($query): ?>
        <h1 class="search-query-display">
            Hasil pencarian untuk "<span class="highlight"><?= htmlspecialchars($query) ?></span>"
        </h1>
        <?php else: ?>
        <h1 class="search-query-display">Pencarian Produk</h1>
        <?php endif; ?>
        <p class="search-result-count">
            Ditemukan <strong><?= number_format($totalProducts) ?></strong> produk
            <?php if ($categorySlug): ?>
                dalam kategori <strong><?= htmlspecialchars($categorySlug) ?></strong>
            <?php endif; ?>
        </p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Filter Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="filter-card">
                <div class="filter-card-header">
                    <i class="fas fa-sliders-h"></i>Filter Pencarian
                </div>
                <div class="filter-card-body">
                    <form method="GET" action="">
                        <?php if ($query): ?>
                        <input type="hidden" name="q" value="<?= htmlspecialchars($query) ?>">
                        <?php endif; ?>
                        
                        <!-- Categories -->
                        <div class="filter-section">
                            <div class="filter-section-title">
                                <i class="fas fa-tags"></i>Kategori
                            </div>
                            <div class="category-list">
                                <div class="category-item">
                                    <input type="radio" name="category" value="" id="catAll" <?= !$categorySlug ? 'checked' : '' ?>>
                                    <label for="catAll">Semua Kategori</label>
                                </div>
                                <?php foreach ($categories as $cat): ?>
                                <div class="category-item">
                                    <input type="radio" name="category" value="<?= htmlspecialchars($cat['slug']) ?>" id="cat<?= $cat['id'] ?>" <?= $categorySlug === $cat['slug'] ? 'checked' : '' ?>>
                                    <label for="cat<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="filter-section">
                            <div class="filter-section-title">
                                <i class="fas fa-money-bill-wave"></i>Rentang Harga
                            </div>
                            <div class="price-range-inputs">
                                <div class="price-input">
                                    <input type="number" name="min_price" placeholder="Min" value="<?= $minPrice ?: '' ?>">
                                </div>
                                <span class="price-separator">—</span>
                                <div class="price-input">
                                    <input type="number" name="max_price" placeholder="Max" value="<?= $maxPrice ?: '' ?>">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="filter-btn-apply">
                            <i class="fas fa-search me-2"></i>Terapkan Filter
                        </button>
                        
                        <?php if ($categorySlug || $minPrice || $maxPrice): ?>
                        <a href="<?= SITE_URL ?>/search.php<?= $query ? '?q=' . urlencode($query) : '' ?>" class="filter-btn-reset">
                            <i class="fas fa-undo me-2"></i>Reset Filter
                        </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Products -->
        <div class="col-lg-9">
            <!-- Header with Sort -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div></div>
                <div class="sort-container">
                    <span class="sort-label">Urutkan:</span>
                    <select class="sort-select" onchange="updateSort(this.value)">
                        <option value="relevance" <?= $sort === 'relevance' ? 'selected' : '' ?>>Paling Relevan</option>
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                        <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Harga Tertinggi</option>
                        <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Terpopuler</option>
                        <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Nama A-Z</option>
                    </select>
                </div>
            </div>
            
            <?php if (empty($products)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="empty-state-title">Produk Tidak Ditemukan</h3>
                <p class="empty-state-text">
                    <?php if ($query): ?>
                    Tidak ada produk yang cocok dengan pencarian "<?= htmlspecialchars($query) ?>".
                    <?php else: ?>
                    Silakan masukkan kata kunci untuk mencari produk.
                    <?php endif; ?>
                    <br>Coba gunakan kata kunci lain atau ubah filter pencarian.
                </p>
                <a href="<?= SITE_URL ?>/index.php" class="empty-state-btn">
                    <i class="fas fa-home"></i>Kembali ke Beranda
                </a>
            </div>
            <?php else: ?>
            
            <!-- Products Grid -->
            <div class="products-grid">
                <?php foreach ($products as $product): 
                    $originalPrice = $product['price'];
                    $salePrice = $product['sale_price'];
                    $discount = $salePrice ? round((($originalPrice - $salePrice) / $originalPrice) * 100) : 0;
                ?>
                <div class="product-card">
                    <a href="<?= SITE_URL ?>/product.php?slug=<?= htmlspecialchars($product['slug']) ?>" class="product-card-image">
                        <?php if ($discount > 0): ?>
                        <span class="product-discount-badge"><?= $discount ?>%</span>
                        <?php endif; ?>
                        <img src="<?= getProductImage($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy">
                        <button type="button" class="product-wishlist-btn" onclick="event.preventDefault(); toggleWishlist(<?= $product['id'] ?>)">
                            <i class="<?= isInWishlist($product['id']) ? 'fas' : 'far' ?> fa-heart"></i>
                        </button>
                    </a>
                    <div class="product-card-body">
                        <a href="<?= SITE_URL ?>/product.php?slug=<?= htmlspecialchars($product['slug']) ?>" class="product-card-title">
                            <?= htmlspecialchars($product['name']) ?>
                        </a>
                        <div class="product-card-price">
                            <?php if ($salePrice): ?>
                            <span class="product-price-current"><?= formatRupiah($salePrice) ?></span>
                            <span class="product-price-original"><?= formatRupiah($originalPrice) ?></span>
                            <?php else: ?>
                            <span class="product-price-current"><?= formatRupiah($originalPrice) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="product-card-meta">
                            <div class="product-rating">
                                <i class="fas fa-star"></i>
                                <span><?= number_format(getProductRating($product['id']) ?: 4.5, 1) ?></span>
                            </div>
                            <span>|</span>
                            <span><?= $product['sold_count'] ?? rand(10, 500) ?> terjual</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination-container">
                <ul class="pagination">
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
            </div>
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

<?php include 'includes/footer.php'; ?>
