<?php
/**
 * Admin Reports Page
 * TeWuNeed E-Commerce Website
 */

require_once '../includes/functions.php';

requireAdminLogin();

$db = getDB();
$admin = getCurrentAdmin();

// Date range filter
$startDate = sanitize($_GET['start_date'] ?? date('Y-m-01')); // First day of current month
$endDate = sanitize($_GET['end_date'] ?? date('Y-m-d')); // Today

// Sales Summary
$stmt = $db->prepare("
    SELECT 
        COUNT(*) as total_orders,
        COALESCE(SUM(total_amount), 0) as total_revenue,
        COALESCE(AVG(total_amount), 0) as avg_order_value
    FROM orders 
    WHERE created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
    AND status != 'cancelled'
");
$stmt->execute([$startDate, $endDate]);
$salesSummary = $stmt->fetch();

// Products Sold
$stmt = $db->prepare("
    SELECT COALESCE(SUM(oi.quantity), 0) as total_products_sold
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
    AND o.status != 'cancelled'
");
$stmt->execute([$startDate, $endDate]);
$productsSold = $stmt->fetchColumn();

// Daily Sales (last 7 days)
$stmt = $db->prepare("
    SELECT DATE(created_at) as date, 
           COUNT(*) as orders, 
           COALESCE(SUM(total_amount), 0) as revenue
    FROM orders 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    AND status != 'cancelled'
    GROUP BY DATE(created_at)
    ORDER BY date
");
$stmt->execute();
$dailySales = $stmt->fetchAll();

// Top Products
$stmt = $db->prepare("
    SELECT p.name, p.image, SUM(oi.quantity) as qty, SUM(oi.price * oi.quantity) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
    AND o.status != 'cancelled'
    GROUP BY oi.product_id
    ORDER BY qty DESC
    LIMIT 10
");
$stmt->execute([$startDate, $endDate]);
$topProducts = $stmt->fetchAll();

// Orders by Status
$stmt = $db->prepare("
    SELECT status, COUNT(*) as count
    FROM orders 
    WHERE created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)
    GROUP BY status
");
$stmt->execute([$startDate, $endDate]);
$ordersByStatus = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$pageTitle = 'Laporan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .stat-card { border-left: 4px solid; }
        .product-img { width: 40px; height: 40px; object-fit: cover; border-radius: 8px; }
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
                <li class="nav-item"><a class="nav-link" href="reviews.php"><i class="fas fa-star"></i>Ulasan</a></li>
                <li class="nav-item"><a class="nav-link active" href="reports.php"><i class="fas fa-chart-bar"></i>Laporan</a></li>
                <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i>Pengaturan</a></li>
                <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
            </ul>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Laporan Penjualan</h4>
        </div>
        
        <!-- Date Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card stat-card" style="border-color: #1a237e;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-0"><?= number_format($salesSummary['total_orders']) ?></h3>
                                <small class="text-muted">Total Pesanan</small>
                            </div>
                            <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                                <i class="fas fa-shopping-cart fa-lg text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="border-color: #FFB300;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-0"><?= formatRupiah($salesSummary['total_revenue']) ?></h3>
                                <small class="text-muted">Total Pendapatan</small>
                            </div>
                            <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                                <i class="fas fa-coins fa-lg text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="border-color: #28a745;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-0"><?= number_format($productsSold) ?></h3>
                                <small class="text-muted">Produk Terjual</small>
                            </div>
                            <div class="rounded-circle bg-success bg-opacity-10 p-3">
                                <i class="fas fa-box fa-lg text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card" style="border-color: #17a2b8;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-0"><?= formatRupiah($salesSummary['avg_order_value']) ?></h3>
                                <small class="text-muted">Rata-rata Order</small>
                            </div>
                            <div class="rounded-circle bg-info bg-opacity-10 p-3">
                                <i class="fas fa-chart-line fa-lg text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Sales Chart -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Penjualan 7 Hari Terakhir</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart" height="100"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Order Status -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Status Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Products -->
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Produk Terlaris</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">#</th>
                            <th class="border-0">Produk</th>
                            <th class="border-0 text-center">Qty Terjual</th>
                            <th class="border-0 text-end">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topProducts as $i => $product): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?= getProductImage($product['image']) ?>" alt="" class="product-img me-3">
                                    <span><?= htmlspecialchars($product['name']) ?></span>
                                </div>
                            </td>
                            <td class="text-center"><?= number_format($product['qty']) ?></td>
                            <td class="text-end"><?= formatRupiah($product['revenue']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($topProducts)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data penjualan</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($dailySales, 'date')) ?>,
                datasets: [{
                    label: 'Pendapatan',
                    data: <?= json_encode(array_column($dailySales, 'revenue')) ?>,
                    borderColor: '#1a237e',
                    backgroundColor: 'rgba(26, 35, 126, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
        
        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [
                        <?= $ordersByStatus['pending'] ?? 0 ?>,
                        <?= $ordersByStatus['processing'] ?? 0 ?>,
                        <?= $ordersByStatus['shipped'] ?? 0 ?>,
                        <?= ($ordersByStatus['completed'] ?? 0) + ($ordersByStatus['delivered'] ?? 0) ?>,
                        <?= $ordersByStatus['cancelled'] ?? 0 ?>
                    ],
                    backgroundColor: ['#ffc107', '#17a2b8', '#007bff', '#28a745', '#dc3545']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>
