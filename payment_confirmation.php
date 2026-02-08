<?php
/**
 * Payment Confirmation Page
 * For non-COD payments - User uploads payment proof
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

requireLogin();

$orderNumber = sanitize($_GET['order'] ?? '');

if (empty($orderNumber)) {
    header('Location: ' . SITE_URL . '/orders.php');
    exit;
}

$db = getDB();

// Get order
$stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ? AND user_id = ?");
$stmt->execute([$orderNumber, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: ' . SITE_URL . '/orders.php');
    exit;
}

// Auto-create payment_confirmations table if not exists
try {
    $db->exec("
        CREATE TABLE IF NOT EXISTS `payment_confirmations` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `order_id` int(11) NOT NULL,
          `payment_proof` varchar(255) NOT NULL,
          `bank_name` varchar(100) DEFAULT NULL,
          `account_name` varchar(100) DEFAULT NULL,
          `transfer_date` date DEFAULT NULL,
          `amount` decimal(15,2) DEFAULT NULL,
          `notes` text DEFAULT NULL,
          `status` enum('pending','confirmed','rejected') DEFAULT 'pending',
          `confirmed_by` int(11) DEFAULT NULL,
          `confirmed_at` datetime DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `order_id` (`order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
} catch (PDOException $e) {
    // Table might already exist, ignore
}

// Check if already has payment confirmation
$existingConfirmation = null;
try {
    $stmt = $db->prepare("SELECT * FROM payment_confirmations WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$order['id']]);
    $existingConfirmation = $stmt->fetch();
} catch (PDOException $e) {
    // Table doesn't exist yet, that's ok
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bankName = sanitize($_POST['bank_name'] ?? '');
    $accountName = sanitize($_POST['account_name'] ?? '');
    $transferDate = sanitize($_POST['transfer_date'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Handle file upload
    if (!empty($_FILES['payment_proof']['name'])) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($_FILES['payment_proof']['type'], $allowedTypes)) {
            $error = 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF.';
        } elseif ($_FILES['payment_proof']['size'] > $maxSize) {
            $error = 'Ukuran file maksimal 5MB.';
        } else {
            // Create upload directory if not exists
            $uploadDir = 'uploads/payment_proofs/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $extension = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
            $filename = 'payment_' . $order['id'] . '_' . time() . '.' . $extension;
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $filepath)) {
                // Save to database
                $stmt = $db->prepare("
                    INSERT INTO payment_confirmations 
                    (order_id, payment_proof, bank_name, account_name, transfer_date, amount, notes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $order['id'],
                    $filename,
                    $bankName,
                    $accountName,
                    $transferDate ?: null,
                    $amount ?: null,
                    $notes
                ]);
                
                // Update order payment status to pending confirmation
                $stmt = $db->prepare("UPDATE orders SET payment_status = 'pending' WHERE id = ?");
                $stmt->execute([$order['id']]);
                
                $success = 'Bukti pembayaran berhasil dikirim! Kami akan memverifikasi pembayaran Anda.';
                
                // Refresh confirmation data
                $stmt = $db->prepare("SELECT * FROM payment_confirmations WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
                $stmt->execute([$order['id']]);
                $existingConfirmation = $stmt->fetch();
            } else {
                $error = 'Gagal mengupload file. Silakan coba lagi.';
            }
        }
    } else {
        $error = 'Pilih file bukti pembayaran.';
    }
}

// Bank account info (this would come from settings in production)
$bankAccounts = [
    ['bank' => 'BCA', 'account' => '1234567890', 'name' => 'PT TeWuNeed Indonesia'],
    ['bank' => 'Mandiri', 'account' => '0987654321', 'name' => 'PT TeWuNeed Indonesia'],
    ['bank' => 'BNI', 'account' => '1122334455', 'name' => 'PT TeWuNeed Indonesia'],
];

$pageTitle = 'Konfirmasi Pembayaran';

include 'includes/header.php';
?>

<style>
    .payment-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .payment-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .payment-header h1 {
        font-size: 1.75rem;
        color: #0f1111;
        margin-bottom: 10px;
    }
    
    .payment-card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 20px;
        overflow: hidden;
    }
    
    .payment-card-header {
        background: #f0f2f2;
        padding: 15px 20px;
        border-bottom: 1px solid #ddd;
        font-weight: 700;
        color: #0f1111;
    }
    
    .payment-card-body {
        padding: 20px;
    }
    
    .bank-info {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        background: #f7fafa;
        border: 1px solid #d5d9d9;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    
    .bank-logo {
        width: 50px;
        height: 50px;
        background: #232f3e;
        color: #fff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
        margin-right: 15px;
    }
    
    .bank-details {
        flex: 1;
    }
    
    .bank-name {
        font-weight: 600;
        color: #0f1111;
    }
    
    .bank-account {
        font-size: 1.1rem;
        font-weight: 700;
        color: #007600;
        font-family: monospace;
    }
    
    .bank-holder {
        font-size: 0.85rem;
        color: #565959;
    }
    
    .copy-btn {
        background: #f0c14b;
        border: 1px solid #a88734;
        border-radius: 4px;
        padding: 5px 10px;
        font-size: 0.8rem;
        cursor: pointer;
    }
    
    .copy-btn:hover {
        background: #eeb933;
    }
    
    .total-amount {
        background: linear-gradient(135deg, #232f3e 0%, #37475a 100%);
        color: #fff;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .total-label {
        font-size: 0.9rem;
        opacity: 0.8;
        margin-bottom: 5px;
    }
    
    .total-value {
        font-size: 1.8rem;
        font-weight: 700;
    }
    
    .upload-area {
        border: 2px dashed #d5d9d9;
        border-radius: 8px;
        padding: 30px;
        text-align: center;
        background: #f7fafa;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .upload-area:hover {
        border-color: #e77600;
        background: #fef8f2;
    }
    
    .upload-area i {
        font-size: 2.5rem;
        color: #888c8c;
        margin-bottom: 10px;
    }
    
    .upload-area p {
        margin: 0;
        color: #565959;
    }
    
    .form-label {
        font-weight: 600;
        color: #0f1111;
        margin-bottom: 5px;
    }
    
    .form-control {
        border: 1px solid #888c8c;
        border-radius: 4px;
        padding: 10px 12px;
    }
    
    .form-control:focus {
        border-color: #e77600;
        box-shadow: 0 0 0 3px rgba(231, 118, 0, 0.2);
    }
    
    .btn-submit {
        background: linear-gradient(to bottom, #f7dfa5, #f0c14b);
        border: 1px solid #a88734;
        border-radius: 8px;
        color: #111;
        font-weight: 600;
        padding: 12px 30px;
        cursor: pointer;
        font-size: 1rem;
    }
    
    .btn-submit:hover {
        background: linear-gradient(to bottom, #f5d78e, #eeb933);
    }
    
    .status-badge {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .status-pending {
        background: #fff3cd;
        color: #856404;
    }
    
    .status-confirmed {
        background: #d4edda;
        color: #155724;
    }
    
    .status-rejected {
        background: #f8d7da;
        color: #721c24;
    }
    
    .proof-preview {
        max-width: 300px;
        border-radius: 8px;
        border: 1px solid #ddd;
    }
</style>

<div class="payment-container my-4">
    <div class="payment-header">
        <h1><i class="fas fa-credit-card me-2"></i>Konfirmasi Pembayaran</h1>
        <p class="text-muted">Order #<?= htmlspecialchars($order['order_number']) ?></p>
    </div>
    
    <?php if ($success): ?>
    <div class="alert alert-success mb-4">
        <i class="fas fa-check-circle me-2"></i><?= $success ?>
    </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
    <div class="alert alert-danger mb-4">
        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-lg-7">
            <!-- Total Amount -->
            <div class="total-amount">
                <div class="total-label">Total yang harus dibayar</div>
                <div class="total-value"><?= formatRupiah($order['total_amount']) ?></div>
            </div>
            
            <!-- Bank Accounts -->
            <div class="payment-card">
                <div class="payment-card-header">
                    <i class="fas fa-university me-2"></i>Transfer ke Rekening
                </div>
                <div class="payment-card-body">
                    <?php foreach ($bankAccounts as $bank): ?>
                    <div class="bank-info">
                        <div class="bank-logo"><?= $bank['bank'] ?></div>
                        <div class="bank-details">
                            <div class="bank-name"><?= $bank['bank'] ?></div>
                            <div class="bank-account"><?= $bank['account'] ?></div>
                            <div class="bank-holder">a.n. <?= $bank['name'] ?></div>
                        </div>
                        <button type="button" class="copy-btn" onclick="copyToClipboard('<?= $bank['account'] ?>')">
                            <i class="fas fa-copy"></i> Salin
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Upload Form or Status -->
            <?php if ($existingConfirmation): ?>
            <div class="payment-card">
                <div class="payment-card-header">
                    <i class="fas fa-file-image me-2"></i>Status Konfirmasi
                </div>
                <div class="payment-card-body text-center">
                    <div class="mb-3">
                        <span class="status-badge status-<?= $existingConfirmation['status'] ?>">
                            <?php 
                            $statusLabels = [
                                'pending' => '⏳ Menunggu Verifikasi',
                                'confirmed' => '✅ Pembayaran Dikonfirmasi',
                                'rejected' => '❌ Ditolak'
                            ];
                            echo $statusLabels[$existingConfirmation['status']];
                            ?>
                        </span>
                    </div>
                    <p class="text-muted mb-3">Bukti pembayaran telah dikirim pada <?= date('d M Y H:i', strtotime($existingConfirmation['created_at'])) ?></p>
                    <img src="uploads/payment_proofs/<?= htmlspecialchars($existingConfirmation['payment_proof']) ?>" alt="Bukti Pembayaran" class="proof-preview">
                    
                    <?php if ($existingConfirmation['status'] === 'rejected'): ?>
                    <hr>
                    <p class="text-danger">Pembayaran ditolak. Silakan upload ulang bukti pembayaran yang benar.</p>
                    <button type="button" class="btn btn-warning" onclick="document.getElementById('uploadSection').style.display='block'; this.style.display='none';">
                        Upload Ulang
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Upload Form -->
            <div class="payment-card" id="uploadSection" style="<?= ($existingConfirmation && $existingConfirmation['status'] !== 'rejected') ? 'display:none;' : '' ?>">
                <div class="payment-card-header">
                    <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                </div>
                <div class="payment-card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="upload-area" for="payment_proof">
                                <i class="fas fa-cloud-upload-alt d-block"></i>
                                <p><strong>Klik untuk upload</strong> atau drag & drop</p>
                                <p class="small">JPG, PNG, GIF maks. 5MB</p>
                            </label>
                            <input type="file" id="payment_proof" name="payment_proof" accept="image/*" style="display:none;" onchange="previewImage(this)" required>
                            <div id="imagePreview" class="text-center mt-3" style="display:none;">
                                <img id="preview" src="" alt="Preview" class="proof-preview">
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nama Bank *</label>
                                <select name="bank_name" class="form-control" required>
                                    <option value="">Pilih Bank</option>
                                    <option value="BCA">BCA</option>
                                    <option value="Mandiri">Mandiri</option>
                                    <option value="BNI">BNI</option>
                                    <option value="BRI">BRI</option>
                                    <option value="CIMB">CIMB Niaga</option>
                                    <option value="Other">Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Pengirim *</label>
                                <input type="text" name="account_name" class="form-control" placeholder="Nama di rekening" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Transfer</label>
                                <input type="date" name="transfer_date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Transfer</label>
                                <input type="number" name="amount" class="form-control" placeholder="<?= $order['total_amount'] ?>" value="<?= $order['total_amount'] ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Catatan (opsional)</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn-submit">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Bukti Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5">
            <!-- Order Summary -->
            <div class="payment-card">
                <div class="payment-card-header">
                    <i class="fas fa-receipt me-2"></i>Detail Pesanan
                </div>
                <div class="payment-card-body">
                    <div class="mb-3">
                        <small class="text-muted">Status Pesanan</small>
                        <div><span class="badge bg-warning"><?= ucfirst($order['status']) ?></span></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Metode Pembayaran</small>
                        <div class="fw-bold"><?= htmlspecialchars($order['payment_method']) ?></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Tanggal Order</small>
                        <div><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span><?= formatRupiah($order['total_amount'] - $order['shipping_amount'] - $order['tax_amount'] + $order['discount_amount']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ongkos Kirim</span>
                        <span><?= formatRupiah($order['shipping_amount']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Pajak</span>
                        <span><?= formatRupiah($order['tax_amount']) ?></span>
                    </div>
                    <?php if ($order['discount_amount'] > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Diskon</span>
                        <span>-<?= formatRupiah($order['discount_amount']) ?></span>
                    </div>
                    <?php endif; ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-primary"><?= formatRupiah($order['total_amount']) ?></strong>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-3">
                <a href="<?= SITE_URL ?>/orders.php" class="btn btn-outline-secondary">
                    <i class="fas fa-list me-2"></i>Lihat Semua Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Nomor rekening berhasil disalin!');
    });
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Make upload area clickable
document.querySelector('.upload-area').addEventListener('click', function() {
    document.getElementById('payment_proof').click();
});
</script>

<?php include 'includes/footer.php'; ?>
