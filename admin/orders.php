<?php
/**
 * Admin Orders Management
 * TeWuNeed E-Commerce Website
 */

require_once '../includes/functions.php';

requireAdminLogin();

$db = getDB();
$admin = getCurrentAdmin();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $orderId = intval($_POST['order_id'] ?? 0);
    $action = $_POST['action'];
    
    if ($orderId > 0) {
        // Get current order data
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        $currentOrder = $stmt->fetch();
        
        if ($currentOrder) {
            $newStatus = '';
            $notes = '';
            $updatePayment = false;
            $restoreStock = false;
            $updateSoldCount = false;
            
            switch ($action) {
                case 'confirm_payment':
                    if ($currentOrder['payment_status'] === 'pending') {
                        $newStatus = 'processing';
                        $notes = 'Pembayaran dikonfirmasi oleh admin';
                        $updatePayment = true;
                        // Update payment confirmation status if exists
                        $db->prepare("UPDATE payment_confirmations SET status = 'confirmed', confirmed_by = ?, confirmed_at = NOW() WHERE order_id = ? AND status = 'pending'")->execute([$_SESSION['admin_id'], $orderId]);
                    }
                    break;
                    
                case 'reject_payment':
                    $rejectReason = sanitize($_POST['reject_reason'] ?? 'Bukti pembayaran tidak valid');
                    $notes = 'Pembayaran ditolak: ' . $rejectReason;
                    // Update payment confirmation status
                    $db->prepare("UPDATE payment_confirmations SET status = 'rejected', confirmed_by = ?, confirmed_at = NOW(), notes = ? WHERE order_id = ? AND status = 'pending'")->execute([$_SESSION['admin_id'], $rejectReason, $orderId]);
                    break;
                    
                case 'ship':
                    if ($currentOrder['status'] === 'processing' && $currentOrder['payment_status'] === 'paid') {
                        $newStatus = 'shipped';
                        $trackingNumber = sanitize($_POST['tracking_number'] ?? '');
                        $notes = 'Pesanan dikirim' . ($trackingNumber ? ' - Resi: ' . $trackingNumber : '');
                        if ($trackingNumber) {
                            $db->prepare("UPDATE orders SET tracking_number = ?, shipped_at = NOW() WHERE id = ?")->execute([$trackingNumber, $orderId]);
                        } else {
                            $db->prepare("UPDATE orders SET shipped_at = NOW() WHERE id = ?")->execute([$orderId]);
                        }
                    }
                    break;
                    
                case 'deliver':
                    if ($currentOrder['status'] === 'shipped') {
                        $newStatus = 'delivered';
                        $notes = 'Pesanan telah terkirim';
                        $db->prepare("UPDATE orders SET delivered_at = NOW() WHERE id = ?")->execute([$orderId]);
                    }
                    break;
                    
                case 'cancel':
                    if (in_array($currentOrder['status'], ['pending', 'processing'])) {
                        $newStatus = 'cancelled';
                        $notes = 'Dibatalkan oleh admin: ' . sanitize($_POST['reason'] ?? 'Tidak ada alasan');
                        $restoreStock = true;
                        // If payment was made, mark for refund
                        if ($currentOrder['payment_status'] === 'paid') {
                            $db->prepare("UPDATE orders SET payment_status = 'refunded' WHERE id = ?")->execute([$orderId]);
                        }
                    }
                    break;
                    
                case 'change_status':
                    $requestedStatus = sanitize($_POST['new_status'] ?? '');
                    $currentStatus = $currentOrder['status'];
                    $paymentStatus = $currentOrder['payment_status'];
                    
                    // Define valid status transitions and rules
                    $statusRules = [
                        'pending' => [
                            'allowed_next' => ['processing', 'cancelled'],
                            'requires_paid' => ['processing'],
                        ],
                        'processing' => [
                            'allowed_next' => ['shipped', 'cancelled'],
                            'requires_paid' => ['shipped'],
                        ],
                        'shipped' => [
                            'allowed_next' => ['delivered', 'processing'],
                            'requires_paid' => ['delivered'],
                        ],
                        'delivered' => [
                            'allowed_next' => ['completed', 'shipped'],
                            'requires_paid' => ['completed'],
                        ],
                        'completed' => [
                            'allowed_next' => [], // Final status
                            'requires_paid' => [],
                        ],
                        'cancelled' => [
                            'allowed_next' => ['pending'], // Can reopen
                            'requires_paid' => [],
                        ],
                    ];
                    
                    // Check if transition is allowed
                    $isAllowed = false;
                    $statusLabels = [
                        'pending' => 'Menunggu Pembayaran',
                        'processing' => 'Diproses',
                        'shipped' => 'Dikirim',
                        'delivered' => 'Terkirim',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan'
                    ];
                    
                    if ($requestedStatus === $currentStatus) {
                        // No change needed
                        break;
                    }
                    
                    // Allow any transition for admin flexibility, but apply business rules
                    $isAllowed = in_array($requestedStatus, ['pending', 'processing', 'shipped', 'delivered', 'completed', 'cancelled']);
                    
                    if ($isAllowed) {
                        // Apply business logic based on requested status
                        switch ($requestedStatus) {
                            case 'pending':
                                $notes = 'Status diubah ke Menunggu Pembayaran';
                                // Reset payment if coming from cancelled
                                if ($currentStatus === 'cancelled') {
                                    $db->prepare("UPDATE orders SET payment_status = 'pending' WHERE id = ?")->execute([$orderId]);
                                }
                                $newStatus = $requestedStatus;
                                break;
                                
                            case 'processing':
                                $notes = 'Status diubah ke Diproses';
                                // Auto-confirm payment if setting to processing
                                if ($paymentStatus === 'pending') {
                                    $updatePayment = true;
                                }
                                $newStatus = $requestedStatus;
                                break;
                                
                            case 'shipped':
                                // Must be paid to ship
                                if ($paymentStatus !== 'paid') {
                                    // Auto-mark as paid
                                    $updatePayment = true;
                                }
                                $notes = 'Status diubah ke Dikirim';
                                $db->prepare("UPDATE orders SET shipped_at = NOW() WHERE id = ? AND shipped_at IS NULL")->execute([$orderId]);
                                $newStatus = $requestedStatus;
                                break;
                                
                            case 'delivered':
                                // Must be paid
                                if ($paymentStatus !== 'paid') {
                                    $updatePayment = true;
                                }
                                $notes = 'Status diubah ke Terkirim';
                                $db->prepare("UPDATE orders SET delivered_at = NOW() WHERE id = ? AND delivered_at IS NULL")->execute([$orderId]);
                                $newStatus = $requestedStatus;
                                break;
                                
                            case 'completed':
                                // Must be paid and delivered
                                if ($paymentStatus !== 'paid') {
                                    $updatePayment = true;
                                }
                                $notes = 'Pesanan selesai';
                                $updateSoldCount = true;
                                $db->prepare("UPDATE orders SET completed_at = NOW() WHERE id = ?")->execute([$orderId]);
                                $newStatus = $requestedStatus;
                                break;
                                
                            case 'cancelled':
                                // Can only cancel pending or processing orders
                                if (in_array($currentStatus, ['pending', 'processing'])) {
                                    $notes = 'Pesanan dibatalkan oleh admin';
                                    $restoreStock = true;
                                    if ($paymentStatus === 'paid') {
                                        $db->prepare("UPDATE orders SET payment_status = 'refunded' WHERE id = ?")->execute([$orderId]);
                                    }
                                    $newStatus = $requestedStatus;
                                } else {
                                    // Cannot cancel shipped/delivered/completed orders
                                    $newStatus = '';
                                }
                                break;
                        }
                    }
                    break;
            }
            
            // Update payment status if needed
            if ($updatePayment) {
                $db->prepare("UPDATE orders SET payment_status = 'paid', payment_date = NOW() WHERE id = ? AND payment_status = 'pending'")->execute([$orderId]);
            }
            
            // Restore stock if needed
            if ($restoreStock && !in_array($currentOrder['status'], ['cancelled'])) {
                $items = getOrderItems($orderId);
                foreach ($items as $item) {
                    $db->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
                }
            }
            
            // Update sold count if completing order
            if ($updateSoldCount && $currentOrder['status'] !== 'completed') {
                $items = getOrderItems($orderId);
                foreach ($items as $item) {
                    $db->prepare("UPDATE products SET sold_count = sold_count + ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
                }
            }
            
            // Update order status and add history
            if ($newStatus && $newStatus !== $currentOrder['status']) {
                $db->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?")->execute([$newStatus, $orderId]);
                $db->prepare("INSERT INTO order_status_history (order_id, status, notes, created_by) VALUES (?, ?, ?, ?)")->execute([$orderId, $newStatus, $notes, $_SESSION['admin_id']]);
            }
        }
    }
    
    header('Location: orders.php' . (isset($_GET['status']) ? '?status=' . $_GET['status'] : ''));
    exit;
}

// Pagination & Filters
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$statusFilter = sanitize($_GET['status'] ?? '');
$search = sanitize($_GET['search'] ?? '');

$where = [];
$params = [];

if ($statusFilter) {
    $where[] = "o.status = ?";
    $params[] = $statusFilter;
}
if ($search) {
    $where[] = "(o.order_number LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%", "%$search%"]);
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Get orders
$stmt = $db->prepare("
    SELECT o.*, u.first_name, u.last_name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    $whereClause 
    ORDER BY o.created_at DESC 
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Get total count
$stmt = $db->prepare("SELECT COUNT(*) FROM orders o JOIN users u ON o.user_id = u.id $whereClause");
$stmt->execute($params);
$totalOrders = $stmt->fetchColumn();
$totalPages = ceil($totalOrders / $limit);

// Stats
$stats = [];
$stmt = $db->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status");
while ($row = $stmt->fetch()) {
    $stats[$row['status']] = $row['count'];
}

$pageTitle = 'Kelola Pesanan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan - Admin <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #0d1333 0%, #1a237e 50%, #3949ab 100%); position: fixed; width: 250px; }
        .sidebar-brand { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand h4 { color: white; margin: 0; }
        .sidebar-brand .logo-white { color: #ffffff; }
        .sidebar-brand .logo-yellow { color: #FFB300; }
        .sidebar-nav .nav-link { color: rgba(255,255,255,0.8); padding: 12px 25px; display: flex; align-items: center; gap: 12px; }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active { color: white; background: rgba(255,255,255,0.1); }
        .sidebar-nav .nav-link i { width: 20px; text-align: center; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .stat-card { border-left: 4px solid; }
        
        /* Professional Status Badge Selector */
        .status-badge-select {
            position: relative;
            display: inline-block;
        }
        .status-badge-select select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            border: none;
            padding: 6px 28px 6px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .status-badge-select::after {
            content: '';
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 4px solid transparent;
            border-right: 4px solid transparent;
            border-top: 5px solid currentColor;
            pointer-events: none;
        }
        .status-badge-select select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.1);
        }
        /* Status Colors */
        .status-pending { background: linear-gradient(135deg, #fff3cd 0%, #ffeeba 100%); color: #856404; }
        .status-pending::after { border-top-color: #856404; }
        .status-processing { background: linear-gradient(135deg, #cce5ff 0%, #b8daff 100%); color: #004085; }
        .status-processing::after { border-top-color: #004085; }
        .status-shipped { background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; }
        .status-shipped::after { border-top-color: #155724; }
        .status-delivered { background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%); color: #0c5460; }
        .status-delivered::after { border-top-color: #0c5460; }
        .status-completed { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: #fff; }
        .status-completed::after { border-top-color: #fff; }
        .status-cancelled { background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%); color: #721c24; }
        .status-cancelled::after { border-top-color: #721c24; }
        
        .status-badge-select select:hover {
            filter: brightness(0.95);
            transform: scale(1.02);
        }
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
                <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i>Pengaturan</a></li>
                <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
            </ul>
        </nav>
    </div>
    
    <div class="main-content">
        <h4 class="mb-4">Kelola Pesanan</h4>
        
        <!-- Stats -->
        <div class="row g-3 mb-4">
            <div class="col-md-2">
                <div class="card stat-card" style="border-color: #ffc107;">
                    <div class="card-body py-3">
                        <h4 class="mb-0"><?= $stats['pending'] ?? 0 ?></h4>
                        <small class="text-muted">Pending</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card" style="border-color: #17a2b8;">
                    <div class="card-body py-3">
                        <h4 class="mb-0"><?= $stats['processing'] ?? 0 ?></h4>
                        <small class="text-muted">Diproses</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card" style="border-color: #007bff;">
                    <div class="card-body py-3">
                        <h4 class="mb-0"><?= $stats['shipped'] ?? 0 ?></h4>
                        <small class="text-muted">Dikirim</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card" style="border-color: #28a745;">
                    <div class="card-body py-3">
                        <h4 class="mb-0"><?= ($stats['delivered'] ?? 0) + ($stats['completed'] ?? 0) ?></h4>
                        <small class="text-muted">Selesai</small>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card" style="border-color: #dc3545;">
                    <div class="card-body py-3">
                        <h4 class="mb-0"><?= $stats['cancelled'] ?? 0 ?></h4>
                        <small class="text-muted">Dibatalkan</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Cari order number, nama, atau email..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="processing" <?= $statusFilter === 'processing' ? 'selected' : '' ?>>Processing</option>
                            <option value="shipped" <?= $statusFilter === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                            <option value="delivered" <?= $statusFilter === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                            <option value="completed" <?= $statusFilter === 'completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="cancelled" <?= $statusFilter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Orders Table -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0">Order</th>
                                <th class="border-0">Pelanggan</th>
                                <th class="border-0 text-end">Total</th>
                                <th class="border-0 text-center">Pembayaran</th>
                                <th class="border-0 text-center">Status</th>
                                <th class="border-0">Tanggal</th>
                                <th class="border-0 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): 
                                $statusBadge = ['pending' => 'warning', 'processing' => 'info', 'shipped' => 'primary', 'delivered' => 'success', 'completed' => 'success', 'cancelled' => 'danger'];
                                $paymentBadge = ['pending' => 'warning', 'paid' => 'success', 'failed' => 'danger', 'refunded' => 'secondary'];
                            ?>
                            <tr>
                                <td>
                                    <a href="order_detail.php?id=<?= $order['id'] ?>" class="fw-bold"><?= $order['order_number'] ?></a>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($order['email']) ?></small>
                                </td>
                                <td class="text-end fw-bold"><?= formatRupiah($order['total_amount']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $paymentBadge[$order['payment_status']] ?? 'secondary' ?>"><?= ucfirst($order['payment_status']) ?></span>
                                </td>
                                <td class="text-center">
                                    <form method="POST" class="d-inline" id="status-form-<?= $order['id'] ?>">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <input type="hidden" name="action" value="change_status">
                                        <div class="status-badge-select status-<?= $order['status'] ?>">
                                            <select name="new_status" onchange="handleStatusChange(this, <?= $order['id'] ?>, '<?= $order['status'] ?>')">
                                                <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?> <?= in_array($order['status'], ['shipped', 'delivered', 'completed']) ? 'disabled' : '' ?>>Pending</option>
                                                <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?> <?= in_array($order['status'], ['completed']) ? 'disabled' : '' ?>>Diproses</option>
                                                <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?> <?= in_array($order['status'], ['completed']) ? 'disabled' : '' ?>>Dikirim</option>
                                                <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?> <?= in_array($order['status'], ['completed']) ? 'disabled' : '' ?>>Terkirim</option>
                                                <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                                                <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?> <?= in_array($order['status'], ['shipped', 'delivered', 'completed']) ? 'disabled' : '' ?>>Dibatalkan</option>
                                            </select>
                                        </div>
                                    </form>
                                </td>
                                <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Aksi</button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="order_detail.php?id=<?= $order['id'] ?>"><i class="fas fa-eye me-2"></i>Lihat Detail</a></li>
                                            <?php if ($order['status'] === 'pending' && $order['payment_status'] === 'pending'): ?>
                                            <li>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                    <button type="submit" name="action" value="confirm_payment" class="dropdown-item"><i class="fas fa-check me-2"></i>Konfirmasi Pembayaran</button>
                                                </form>
                                            </li>
                                            <?php endif; ?>
                                            <?php if ($order['status'] === 'processing'): ?>
                                            <li>
                                                <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#shipModal" data-order-id="<?= $order['id'] ?>"><i class="fas fa-truck me-2"></i>Kirim Pesanan</a>
                                            </li>
                                            <?php endif; ?>
                                            <?php if ($order['status'] === 'shipped'): ?>
                                            <li>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                    <button type="submit" name="action" value="deliver" class="dropdown-item"><i class="fas fa-check-double me-2"></i>Tandai Terkirim</button>
                                                </form>
                                            </li>
                                            <?php endif; ?>
                                            <?php if (in_array($order['status'], ['pending', 'processing'])): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a href="#" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#cancelModal" data-order-id="<?= $order['id'] ?>"><i class="fas fa-times me-2"></i>Batalkan</a>
                                            </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($orders)): ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada pesanan</td></tr>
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
                            <a class="page-link" href="?page=<?= $i ?>&status=<?= $statusFilter ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Ship Modal -->
    <div class="modal fade" id="shipModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="order_id" id="shipOrderId">
                    <div class="modal-header">
                        <h5 class="modal-title">Kirim Pesanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nomor Resi</label>
                            <input type="text" name="tracking_number" class="form-control" placeholder="Masukkan nomor resi">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="action" value="ship" class="btn btn-primary">Kirim</button>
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
                    <input type="hidden" name="order_id" id="cancelOrderId">
                    <div class="modal-header">
                        <h5 class="modal-title">Batalkan Pesanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alasan Pembatalan</label>
                            <textarea name="reason" class="form-control" rows="3" required></textarea>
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('shipModal').addEventListener('show.bs.modal', function(e) {
            document.getElementById('shipOrderId').value = e.relatedTarget.dataset.orderId;
        });
        document.getElementById('cancelModal').addEventListener('show.bs.modal', function(e) {
            document.getElementById('cancelOrderId').value = e.relatedTarget.dataset.orderId;
        });
        
        // Handle status change with confirmations
        function handleStatusChange(selectElement, orderId, currentStatus) {
            const newStatus = selectElement.value;
            const form = document.getElementById('status-form-' + orderId);
            
            // Status labels in Indonesian
            const statusLabels = {
                'pending': 'Menunggu Pembayaran',
                'processing': 'Diproses',
                'shipped': 'Dikirim',
                'delivered': 'Terkirim',
                'completed': 'Selesai',
                'cancelled': 'Dibatalkan'
            };
            
            // No change
            if (newStatus === currentStatus) {
                return;
            }
            
            // Confirmation for critical actions
            if (newStatus === 'cancelled') {
                if (confirm('⚠️ PERHATIAN!\n\nAnda akan membatalkan pesanan ini.\n\n- Stok produk akan dikembalikan\n- Jika sudah dibayar, akan ditandai untuk refund\n\nLanjutkan membatalkan pesanan?')) {
                    form.submit();
                } else {
                    selectElement.value = currentStatus;
                }
                return;
            }
            
            if (newStatus === 'completed') {
                if (confirm('✅ Konfirmasi Penyelesaian\n\nAnda akan menandai pesanan ini sebagai SELESAI.\n\n- Jumlah terjual produk akan diperbarui\n- Status ini bersifat final\n\nLanjutkan?')) {
                    form.submit();
                } else {
                    selectElement.value = currentStatus;
                }
                return;
            }
            
            // Info for status that will auto-update payment
            if ((newStatus === 'processing' || newStatus === 'shipped' || newStatus === 'delivered') && currentStatus === 'pending') {
                if (confirm('ℹ️ Informasi\n\nMengubah status ke "' + statusLabels[newStatus] + '" akan otomatis:\n\n- Menandai pembayaran sebagai LUNAS\n- Mencatat tanggal pembayaran\n\nLanjutkan?')) {
                    form.submit();
                } else {
                    selectElement.value = currentStatus;
                }
                return;
            }
            
            // Direct submit for other status changes
            form.submit();
        }
    </script>
</body>
</html>
