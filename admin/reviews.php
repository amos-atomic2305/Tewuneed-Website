<?php
/**
 * Admin Product Reviews Management
 * TeWuNeed E-Commerce Website
 */

require_once '../includes/functions.php';

requireAdminLogin();

$db = getDB();
$admin = getCurrentAdmin();

// Handle actions
$action = $_GET['action'] ?? '';
$message = '';
$error = '';

// Update review status
if ($action === 'approve' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $db->prepare("UPDATE product_reviews SET status = 'approved' WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Ulasan berhasil disetujui';
    } else {
        $error = 'Gagal menyetujui ulasan';
    }
}

if ($action === 'reject' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $db->prepare("UPDATE product_reviews SET status = 'rejected' WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Ulasan berhasil ditolak';
    } else {
        $error = 'Gagal menolak ulasan';
    }
}

if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $db->prepare("DELETE FROM product_reviews WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = 'Ulasan berhasil dihapus';
    } else {
        $error = 'Gagal menghapus ulasan';
    }
}

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 15;
$offset = ($page - 1) * $limit;

// Filter
$statusFilter = sanitize($_GET['status'] ?? '');

$where = [];
$params = [];

if ($statusFilter) {
    $where[] = "r.status = ?";
    $params[] = $statusFilter;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$stmt = $db->prepare("SELECT COUNT(*) FROM product_reviews r $whereClause");
$stmt->execute($params);
$totalReviews = $stmt->fetchColumn();
$totalPages = ceil($totalReviews / $limit);

// Get reviews
$stmt = $db->prepare("
    SELECT r.*, p.name as product_name, p.image as product_image, 
           u.first_name, u.last_name, u.email
    FROM product_reviews r 
    LEFT JOIN products p ON r.product_id = p.id 
    LEFT JOIN users u ON r.user_id = u.id 
    $whereClause 
    ORDER BY r.created_at DESC 
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$reviews = $stmt->fetchAll();

// Get status counts
$stmt = $db->query("SELECT status, COUNT(*) as count FROM product_reviews GROUP BY status");
$statusCounts = [];
while ($row = $stmt->fetch()) {
    $statusCounts[$row['status']] = $row['count'];
}

$pageTitle = 'Kelola Ulasan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan - Admin <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #0d1333 0%, #1a237e 50%, #3949ab 100%); position: fixed; width: 250px; top: 0; left: 0; z-index: 100; }
        .sidebar-brand { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand h4 { color: white; margin: 0; }
        .sidebar-brand .logo-white { color: #ffffff; }
        .sidebar-brand .logo-yellow { color: #FFB300; }
        .sidebar-nav { padding: 20px 0; }
        .sidebar-nav .nav-link { color: rgba(255,255,255,0.8); padding: 12px 25px; display: flex; align-items: center; gap: 12px; transition: all 0.3s; }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active { color: white; background: rgba(255,255,255,0.1); }
        .sidebar-nav .nav-link i { width: 20px; text-align: center; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        .rating-stars { color: #fbbf24; }
        .review-text { max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar d-none d-md-block">
        <div class="sidebar-brand">
            <h4><span class="logo-white">TEWU</span><span class="logo-yellow">NEED</span></h4>
            <small class="text-white-50">Admin Panel</small>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-box"></i>Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="categories.php"><i class="fas fa-tags"></i>Kategori</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i>Pesanan</a></li>
                <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i>Pelanggan</a></li>
                <li class="nav-item"><a class="nav-link" href="coupons.php"><i class="fas fa-ticket-alt"></i>Kupon</a></li>
                <li class="nav-item"><a class="nav-link active" href="reviews.php"><i class="fas fa-star"></i>Ulasan</a></li>
                <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i>Pengaturan</a></li>
                <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
            </ul>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Kelola Ulasan</h4>
        </div>
        
        <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Status Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="fas fa-clock fa-lg text-warning"></i>
                        </div>
                        <div>
                            <h3 class="mb-0"><?= $statusCounts['pending'] ?? 0 ?></h3>
                            <small class="text-muted">Menunggu Persetujuan</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="fas fa-check fa-lg text-success"></i>
                        </div>
                        <div>
                            <h3 class="mb-0"><?= $statusCounts['approved'] ?? 0 ?></h3>
                            <small class="text-muted">Disetujui</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                            <i class="fas fa-times fa-lg text-danger"></i>
                        </div>
                        <div>
                            <h3 class="mb-0"><?= $statusCounts['rejected'] ?? 0 ?></h3>
                            <small class="text-muted">Ditolak</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Disetujui</option>
                            <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Reviews Table -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">Produk</th>
                                <th class="border-0">Pengguna</th>
                                <th class="border-0 text-center">Rating</th>
                                <th class="border-0">Ulasan</th>
                                <th class="border-0">Tanggal</th>
                                <th class="border-0 text-center">Status</th>
                                <th class="border-0 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $review): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= getProductImage($review['product_image']) ?>" alt="" class="product-img me-3">
                                        <div class="fw-bold"><?= htmlspecialchars($review['product_name'] ?? 'N/A') ?></div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($review['first_name'] . ' ' . $review['last_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($review['email']) ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="rating-stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?= $i <= $review['rating'] ? '' : '-o' ?>"></i>
                                        <?php endfor; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($review['title']): ?>
                                    <strong><?= htmlspecialchars($review['title']) ?></strong><br>
                                    <?php endif; ?>
                                    <span class="review-text" title="<?= htmlspecialchars($review['review_text']) ?>">
                                        <?= htmlspecialchars($review['review_text'] ?? '-') ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($review['created_at'])) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $review['status'] === 'approved' ? 'success' : ($review['status'] === 'pending' ? 'warning' : 'danger') ?>">
                                        <?= ucfirst($review['status']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($review['status'] !== 'approved'): ?>
                                    <a href="?action=approve&id=<?= $review['id'] ?>" class="btn btn-sm btn-outline-success" title="Setujui">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <?php endif; ?>
                                    <?php if ($review['status'] !== 'rejected'): ?>
                                    <a href="?action=reject&id=<?= $review['id'] ?>" class="btn btn-sm btn-outline-warning" title="Tolak">
                                        <i class="fas fa-ban"></i>
                                    </a>
                                    <?php endif; ?>
                                    <a href="?action=delete&id=<?= $review['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus ulasan ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($reviews)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-star fa-2x mb-3 d-block"></i>
                                    Belum ada ulasan produk
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <?php if ($totalPages > 1): ?>
            <div class="card-footer bg-white">
                <nav>
                    <ul class="pagination justify-content-center mb-0">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&status=<?= $statusFilter ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
