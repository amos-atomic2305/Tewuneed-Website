<?php
/**
 * Order Confirmation Page
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

requireLogin();

$orderNumber = sanitize($_GET['order'] ?? '');

if (empty($orderNumber)) {
    header('Location: ' . SITE_URL . '/orders.php');
    exit;
}

// Get order
$db = getDB();
$stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ? AND user_id = ?");
$stmt->execute([$orderNumber, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: ' . SITE_URL . '/orders.php');
    exit;
}

// Get order items
$orderItems = getOrderItems($order['id']);

$pageTitle = 'Konfirmasi Pesanan';

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Message -->
            <div class="text-center mb-5">
                <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                    <i class="fas fa-check fa-3x text-white"></i>
                </div>
                <h2 class="mb-3">Pesanan Berhasil Dibuat!</h2>
                <p class="text-muted fs-5">Terima kasih telah berbelanja di <?= SITE_NAME ?></p>
            </div>
            
            <!-- Order Info Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-receipt me-2 text-primary"></i>Detail Pesanan</h5>
                        <span class="badge bg-warning fs-6"><?= ucfirst($order['status']) ?></span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Nomor Pesanan</h6>
                            <p class="fw-bold fs-5 text-primary mb-3"><?= htmlspecialchars($order['order_number']) ?></p>
                            
                            <h6 class="text-muted mb-2">Tanggal Pesanan</h6>
                            <p class="mb-3"><?= date('d F Y, H:i', strtotime($order['created_at'])) ?></p>
                            
                            <h6 class="text-muted mb-2">Metode Pembayaran</h6>
                            <p class="mb-0"><?= htmlspecialchars($order['payment_method']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Alamat Pengiriman</h6>
                            <p class="mb-0" style="white-space: pre-line;"><?= htmlspecialchars($order['shipping_address']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Items -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-box me-2 text-primary"></i>Produk Dipesan</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 ps-4">Produk</th>
                                    <th class="border-0 text-center">Harga</th>
                                    <th class="border-0 text-center">Jumlah</th>
                                    <th class="border-0 text-end pe-4">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= getProductImage($item['image']) ?>" alt="" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            <span><?= htmlspecialchars($item['name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle"><?= formatRupiah($item['price']) ?></td>
                                    <td class="text-center align-middle"><?= $item['quantity'] ?></td>
                                    <td class="text-end pe-4 align-middle fw-bold"><?= formatRupiah($item['total']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal</span>
                                <span><?= formatRupiah($order['total_amount'] - $order['shipping_amount'] - $order['tax_amount'] + $order['discount_amount']) ?></span>
                            </div>
                            <?php if ($order['discount_amount'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Diskon</span>
                                <span class="text-success">-<?= formatRupiah($order['discount_amount']) ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Ongkos Kirim</span>
                                <span><?= $order['shipping_amount'] > 0 ? formatRupiah($order['shipping_amount']) : 'Gratis' ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Pajak</span>
                                <span><?= formatRupiah($order['tax_amount']) ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong class="fs-5">Total</strong>
                                <strong class="fs-5 text-primary"><?= formatRupiah($order['total_amount']) ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Payment Instructions / Confirmation -->
            <?php 
            // Check if payment method is COD
            $isCOD = stripos($order['payment_method'], 'COD') !== false || stripos($order['payment_method'], 'Bayar di Tempat') !== false;
            ?>
            
            <?php if (!$isCOD && $order['payment_status'] === 'pending'): ?>
            <div class="card border-0 shadow-sm border-warning mb-4">
                <div class="card-header" style="background: linear-gradient(135deg, #f0c14b 0%, #e5a800 100%);">
                    <h5 class="mb-0 text-dark"><i class="fas fa-credit-card me-2"></i>Konfirmasi Pembayaran Diperlukan</h5>
                </div>
                <div class="card-body text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-file-upload fa-3x text-warning"></i>
                    </div>
                    <h5>Silakan upload bukti pembayaran Anda</h5>
                    <p class="text-muted mb-4">Total yang harus dibayar: <strong class="text-primary"><?= formatRupiah($order['total_amount']) ?></strong></p>
                    <a href="<?= SITE_URL ?>/payment_confirmation.php?order=<?= htmlspecialchars($order['order_number']) ?>" class="btn btn-lg px-5" style="background: linear-gradient(to bottom, #f7dfa5, #f0c14b); border: 1px solid #a88734; color: #111; font-weight: 600;">
                        <i class="fas fa-upload me-2"></i>Konfirmasi Pembayaran
                    </a>
                    <p class="mt-3 mb-0 text-muted small">
                        <i class="fas fa-clock me-1"></i>Selesaikan pembayaran dalam waktu 24 jam
                    </p>
                </div>
            </div>
            <?php elseif ($isCOD): ?>
            <div class="card border-0 shadow-sm border-info mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-hand-holding-usd me-2"></i>Bayar di Tempat (COD)</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">Pesanan Anda akan segera diproses dan dikirim.</p>
                    <p class="mb-0 text-muted"><i class="fas fa-info-circle me-1"></i>Siapkan uang tunai <strong class="text-primary"><?= formatRupiah($order['total_amount']) ?></strong> saat menerima paket.</p>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Actions -->
            <div class="d-flex justify-content-center gap-3">
                <?php if (!$isCOD && $order['payment_status'] === 'pending'): ?>
                <a href="<?= SITE_URL ?>/payment_confirmation.php?order=<?= htmlspecialchars($order['order_number']) ?>" class="btn btn-warning btn-lg px-4">
                    <i class="fas fa-upload me-2"></i>Konfirmasi Pembayaran
                </a>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/orders.php" class="btn btn-primary btn-lg px-4">
                    <i class="fas fa-list me-2"></i>Lihat Semua Pesanan
                </a>
                <a href="<?= SITE_URL ?>/index.php" class="btn btn-outline-primary btn-lg px-4">
                    <i class="fas fa-shopping-bag me-2"></i>Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
