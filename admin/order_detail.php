<?php
/**
 * Admin Order Detail Page
 * TeWuNeed E-Commerce Website
 */

require_once '../includes/functions.php';

requireAdminLogin();

$db = getDB();
$admin = getCurrentAdmin();

$orderId = intval($_GET['id'] ?? 0);

if ($orderId <= 0) {
    header('Location: orders.php');
    exit;
}

// Get order details
$stmt = $db->prepare("
    SELECT o.*, u.first_name, u.last_name, u.email, u.phone as user_phone
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Get order items
$orderItems = getOrderItems($orderId);

// Get order status history
$stmt = $db->prepare("
    SELECT osh.*, a.username as admin_name
    FROM order_status_history osh
    LEFT JOIN admin_users a ON osh.created_by = a.id
    WHERE osh.order_id = ?
    ORDER BY osh.created_at DESC
");
$stmt->execute([$orderId]);
$statusHistory = $stmt->fetchAll();

// Get payment confirmation if exists
$stmt = $db->prepare("SELECT * FROM payment_confirmations WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$orderId]);
$paymentConfirmation = $stmt->fetch();

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $newStatus = '';
    $notes = '';
    
    switch ($action) {
        case 'confirm_payment':
            $newStatus = 'processing';
            $notes = 'Payment confirmed by admin';
            $db->prepare("UPDATE orders SET payment_status = 'paid', payment_date = NOW() WHERE id = ?")->execute([$orderId]);
            if ($paymentConfirmation) {
                $db->prepare("UPDATE payment_confirmations SET status = 'confirmed', confirmed_by = ?, confirmed_at = NOW() WHERE id = ?")->execute([$_SESSION['admin_id'], $paymentConfirmation['id']]);
            }
            break;
        case 'reject_payment':
            $rejectReason = sanitize($_POST['reject_reason'] ?? 'Bukti pembayaran tidak valid');
            $notes = 'Payment rejected: ' . $rejectReason;
            if ($paymentConfirmation) {
                $db->prepare("UPDATE payment_confirmations SET status = 'rejected', confirmed_by = ?, confirmed_at = NOW(), notes = ? WHERE id = ?")->execute([$_SESSION['admin_id'], $rejectReason, $paymentConfirmation['id']]);
            }
            break;
        case 'ship':
            $newStatus = 'shipped';
            $trackingNumber = sanitize($_POST['tracking_number'] ?? '');
            $notes = 'Order shipped' . ($trackingNumber ? ' - Tracking: ' . $trackingNumber : '');
            if ($trackingNumber) {
                $db->prepare("UPDATE orders SET tracking_number = ? WHERE id = ?")->execute([$trackingNumber, $orderId]);
            }
            break;
        case 'deliver':
            $newStatus = 'delivered';
            $notes = 'Order marked as delivered';
            break;
        case 'complete':
            $newStatus = 'completed';
            $notes = 'Order completed';
            break;
        case 'cancel':
            $newStatus = 'cancelled';
            $notes = 'Cancelled by admin: ' . sanitize($_POST['reason'] ?? '');
            // Restore stock
            foreach ($orderItems as $item) {
                $db->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
            }
            break;
    }
    
    if ($newStatus) {
        $db->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$newStatus, $orderId]);
        $db->prepare("INSERT INTO order_status_history (order_id, status, notes, created_by) VALUES (?, ?, ?, ?)")->execute([$orderId, $newStatus, $notes, $_SESSION['admin_id']]);
    }
    
    header('Location: order_detail.php?id=' . $orderId);
    exit;
}

$statusBadge = [
    'pending' => 'warning',
    'processing' => 'info',
    'shipped' => 'primary',
    'delivered' => 'success',
    'completed' => 'success',
    'cancelled' => 'danger',
    'refunded' => 'secondary'
];

$statusText = [
    'pending' => 'Menunggu Pembayaran',
    'processing' => 'Diproses',
    'shipped' => 'Dikirim',
    'delivered' => 'Terkirim',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan',
    'refunded' => 'Dikembalikan'
];

$paymentBadge = [
    'pending' => 'warning',
    'paid' => 'success',
    'failed' => 'danger',
    'refunded' => 'secondary'
];

$pageTitle = 'Detail Pesanan #' . $order['order_number'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Admin <?= SITE_NAME ?></title>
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
        .card-header { background: transparent; border-bottom: 1px solid #eee; padding: 20px; }
        .card-header h5 { margin: 0; font-weight: 600; }
        .order-header { background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%); color: white; border-radius: 15px; padding: 25px; margin-bottom: 25px; }
        .order-number { font-size: 1.5rem; font-weight: 700; }
        .product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .timeline { position: relative; padding-left: 30px; }
        .timeline::before { content: ''; position: absolute; left: 8px; top: 0; bottom: 0; width: 2px; background: #e9ecef; }
        .timeline-item { position: relative; padding-bottom: 20px; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-dot { position: absolute; left: -26px; width: 16px; height: 16px; border-radius: 50%; background: #1a237e; border: 3px solid #fff; box-shadow: 0 0 0 2px #1a237e; }
        .timeline-content { background: #f8f9fa; padding: 15px; border-radius: 8px; }
        .info-label { font-size: 0.8rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; }
        .info-value { font-weight: 600; color: #212529; }
        .action-btn { padding: 10px 20px; border-radius: 8px; font-weight: 500; transition: all 0.3s; }
        .action-btn:hover { transform: translateY(-2px); }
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
                <li class="nav-item"><a class="nav-link active" href="orders.php"><i class="fas fa-shopping-cart"></i>Pesanan</a></li>
                <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i>Pelanggan</a></li>
                <li class="nav-item"><a class="nav-link" href="coupons.php"><i class="fas fa-ticket-alt"></i>Kupon</a></li>
                <li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fa-chart-bar"></i>Laporan</a></li>
                <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i>Pengaturan</a></li>
                <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
            </ul>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Back Button -->
        <a href="orders.php" class="btn btn-outline-secondary mb-4">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Pesanan
        </a>
        
        <!-- Order Header -->
        <div class="order-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="order-number"><?= htmlspecialchars($order['order_number']) ?></div>
                    <div class="mt-2">
                        <span class="badge bg-<?= $statusBadge[$order['status']] ?? 'secondary' ?> me-2" style="font-size: 0.9rem;">
                            <?= $statusText[$order['status']] ?? ucfirst($order['status']) ?>
                        </span>
                        <span class="badge bg-<?= $paymentBadge[$order['payment_status']] ?? 'secondary' ?>" style="font-size: 0.9rem;">
                            Pembayaran: <?= ucfirst($order['payment_status']) ?>
                        </span>
                    </div>
                    <div class="mt-2 opacity-75">
                        <i class="fas fa-calendar me-1"></i><?= date('d F Y, H:i', strtotime($order['created_at'])) ?>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="h2 mb-0"><?= formatRupiah($order['total_amount']) ?></div>
                    <small class="opacity-75">Total Pembayaran</small>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-box me-2"></i>Produk Dipesan</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0">Produk</th>
                                    <th class="border-0 text-center">Harga</th>
                                    <th class="border-0 text-center">Jumlah</th>
                                    <th class="border-0 text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?= getProductImage($item['image']) ?>" alt="" class="product-img me-3">
                                            <div>
                                                <div class="fw-500"><?= htmlspecialchars($item['name']) ?></div>
                                                <small class="text-muted">ID: <?= $item['product_id'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle"><?= formatRupiah($item['price']) ?></td>
                                    <td class="text-center align-middle"><?= $item['quantity'] ?></td>
                                    <td class="text-end align-middle fw-bold"><?= formatRupiah($item['total']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white">
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td>Subtotal</td>
                                        <td class="text-end"><?= formatRupiah($order['total_amount'] - $order['shipping_amount'] - $order['tax_amount'] + $order['discount_amount']) ?></td>
                                    </tr>
                                    <?php if ($order['discount_amount'] > 0): ?>
                                    <tr>
                                        <td>Diskon</td>
                                        <td class="text-end text-success">-<?= formatRupiah($order['discount_amount']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td>Ongkos Kirim</td>
                                        <td class="text-end"><?= formatRupiah($order['shipping_amount']) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Pajak</td>
                                        <td class="text-end"><?= formatRupiah($order['tax_amount']) ?></td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="fw-bold">Total</td>
                                        <td class="text-end fw-bold text-primary fs-5"><?= formatRupiah($order['total_amount']) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Confirmation -->
                <?php if ($paymentConfirmation): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-receipt me-2"></i>Konfirmasi Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <?php if ($paymentConfirmation['proof_image']): ?>
                                <a href="<?= SITE_URL ?>/uploads/payments/<?= $paymentConfirmation['proof_image'] ?>" target="_blank">
                                    <img src="<?= SITE_URL ?>/uploads/payments/<?= $paymentConfirmation['proof_image'] ?>" alt="Bukti Pembayaran" class="img-fluid rounded">
                                </a>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <div class="info-label">Bank Pengirim</div>
                                    <div class="info-value"><?= htmlspecialchars($paymentConfirmation['bank_name']) ?></div>
                                </div>
                                <div class="mb-3">
                                    <div class="info-label">Nama Pengirim</div>
                                    <div class="info-value"><?= htmlspecialchars($paymentConfirmation['account_name']) ?></div>
                                </div>
                                <div class="mb-3">
                                    <div class="info-label">Jumlah Transfer</div>
                                    <div class="info-value"><?= formatRupiah($paymentConfirmation['amount']) ?></div>
                                </div>
                                <div class="mb-3">
                                    <div class="info-label">Tanggal Transfer</div>
                                    <div class="info-value"><?= date('d F Y', strtotime($paymentConfirmation['transfer_date'])) ?></div>
                                </div>
                                <div class="mb-3">
                                    <div class="info-label">Status</div>
                                    <span class="badge bg-<?= $paymentConfirmation['status'] === 'confirmed' ? 'success' : ($paymentConfirmation['status'] === 'rejected' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($paymentConfirmation['status']) ?>
                                    </span>
                                </div>
                                
                                <?php if ($paymentConfirmation['status'] === 'pending' && $order['status'] === 'pending'): ?>
                                <div class="d-flex gap-2 mt-4">
                                    <form method="POST" class="d-inline">
                                        <button type="submit" name="action" value="confirm_payment" class="btn btn-success action-btn">
                                            <i class="fas fa-check me-2"></i>Konfirmasi Pembayaran
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-danger action-btn" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                        <i class="fas fa-times me-2"></i>Tolak
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Status History -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-history me-2"></i>Riwayat Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <?php foreach ($statusHistory as $history): ?>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge bg-<?= $statusBadge[$history['status']] ?? 'secondary' ?> mb-1">
                                                <?= $statusText[$history['status']] ?? ucfirst($history['status']) ?>
                                            </span>
                                            <p class="mb-0 text-muted small"><?= htmlspecialchars($history['notes']) ?></p>
                                        </div>
                                        <small class="text-muted"><?= date('d M Y H:i', strtotime($history['created_at'])) ?></small>
                                    </div>
                                    <?php if ($history['admin_name']): ?>
                                    <small class="text-muted">oleh: <?= htmlspecialchars($history['admin_name']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Actions -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-cogs me-2"></i>Aksi</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($order['status'] === 'pending' && $order['payment_status'] === 'pending' && !$paymentConfirmation): ?>
                        <form method="POST" class="mb-2">
                            <button type="submit" name="action" value="confirm_payment" class="btn btn-success w-100 action-btn">
                                <i class="fas fa-check me-2"></i>Konfirmasi Pembayaran
                            </button>
                        </form>
                        <?php endif; ?>
                        
                        <?php if ($order['status'] === 'processing'): ?>
                        <button type="button" class="btn btn-primary w-100 action-btn mb-2" data-bs-toggle="modal" data-bs-target="#shipModal">
                            <i class="fas fa-truck me-2"></i>Kirim Pesanan
                        </button>
                        <?php endif; ?>
                        
                        <?php if ($order['status'] === 'shipped'): ?>
                        <form method="POST" class="mb-2">
                            <button type="submit" name="action" value="deliver" class="btn btn-info w-100 action-btn">
                                <i class="fas fa-check-double me-2"></i>Tandai Terkirim
                            </button>
                        </form>
                        <?php endif; ?>
                        
                        <?php if ($order['status'] === 'delivered'): ?>
                        <form method="POST" class="mb-2">
                            <button type="submit" name="action" value="complete" class="btn btn-success w-100 action-btn">
                                <i class="fas fa-check-circle me-2"></i>Selesaikan Pesanan
                            </button>
                        </form>
                        <?php endif; ?>
                        
                        <?php if (in_array($order['status'], ['pending', 'processing'])): ?>
                        <button type="button" class="btn btn-outline-danger w-100 action-btn" data-bs-toggle="modal" data-bs-target="#cancelModal">
                            <i class="fas fa-times me-2"></i>Batalkan Pesanan
                        </button>
                        <?php endif; ?>
                        
                        <?php if ($order['status'] === 'completed' || $order['status'] === 'cancelled'): ?>
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-info-circle me-1"></i>Tidak ada aksi yang tersedia
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Customer Info -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-user me-2"></i>Informasi Pelanggan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="info-label">Nama</div>
                            <div class="info-value"><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Email</div>
                            <div class="info-value"><?= htmlspecialchars($order['email']) ?></div>
                        </div>
                        <div>
                            <div class="info-label">Telepon</div>
                            <div class="info-value"><?= htmlspecialchars($order['user_phone'] ?? '-') ?></div>
                        </div>
                    </div>
                </div>
                
                <!-- Shipping Info -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-shipping-fast me-2"></i>Alamat Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="white-space: pre-line;"><?= htmlspecialchars($order['shipping_address']) ?></p>
                    </div>
                    <?php if ($order['tracking_number']): ?>
                    <div class="card-footer bg-light">
                        <div class="info-label">Nomor Resi</div>
                        <div class="info-value"><?= htmlspecialchars($order['tracking_number']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Payment Info -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-credit-card me-2"></i>Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="info-label">Metode</div>
                            <div class="info-value"><?= htmlspecialchars($order['payment_method']) ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Status</div>
                            <span class="badge bg-<?= $paymentBadge[$order['payment_status']] ?? 'secondary' ?>">
                                <?= ucfirst($order['payment_status']) ?>
                            </span>
                        </div>
                        <?php if ($order['payment_date']): ?>
                        <div>
                            <div class="info-label">Tanggal Pembayaran</div>
                            <div class="info-value"><?= date('d F Y, H:i', strtotime($order['payment_date'])) ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Notes -->
                <?php if ($order['notes']): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-sticky-note me-2"></i>Catatan</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0"><?= nl2br(htmlspecialchars($order['notes'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Ship Modal -->
    <div class="modal fade" id="shipModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Kirim Pesanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nomor Resi</label>
                            <input type="text" name="tracking_number" class="form-control" placeholder="Masukkan nomor resi (opsional)">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="action" value="ship" class="btn btn-primary">Kirim Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Cancel Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Batalkan Pesanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alasan Pembatalan</label>
                            <textarea name="reason" class="form-control" rows="3" required placeholder="Masukkan alasan pembatalan..."></textarea>
                        </div>
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Stok produk akan dikembalikan setelah pesanan dibatalkan.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="action" value="cancel" class="btn btn-danger">Batalkan Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Reject Payment Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Tolak Pembayaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan</label>
                            <textarea name="reject_reason" class="form-control" rows="3" required placeholder="Masukkan alasan penolakan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="action" value="reject_payment" class="btn btn-danger">Tolak Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
