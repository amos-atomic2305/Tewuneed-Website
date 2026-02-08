<?php
/**
 * Checkout Page
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

requireLogin();

$cartItems = getCartItems();
$cartTotal = getCartTotal();

if (empty($cartItems)) {
    header('Location: ' . SITE_URL . '/cart.php');
    exit;
}

$user = getCurrentUser();

// Get user addresses
$db = getDB();
$stmt = $db->prepare("SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC");
$stmt->execute([$_SESSION['user_id']]);
$addresses = $stmt->fetchAll();

// Get shipping methods
$stmt = $db->query("SELECT * FROM shipping_methods WHERE status = 'active'");
$shippingMethods = $stmt->fetchAll();

// Get payment methods
$stmt = $db->query("SELECT * FROM payment_methods WHERE status = 'active'");
$paymentMethods = $stmt->fetchAll();

// Get applied coupon
$appliedCoupon = $_SESSION['applied_coupon'] ?? null;
$discount = $appliedCoupon['discount'] ?? 0;

$error = '';
$pageTitle = 'Checkout';

// Handle checkout submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $addressId = intval($_POST['address_id'] ?? 0);
    $shippingMethodId = intval($_POST['shipping_method'] ?? 0);
    $paymentMethodId = intval($_POST['payment_method'] ?? 0);
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Validate
    if ($addressId <= 0) {
        $error = 'Pilih alamat pengiriman';
    } elseif ($shippingMethodId <= 0) {
        $error = 'Pilih metode pengiriman';
    } elseif ($paymentMethodId <= 0) {
        $error = 'Pilih metode pembayaran';
    } else {
        // Get address
        $stmt = $db->prepare("SELECT * FROM user_addresses WHERE id = ? AND user_id = ?");
        $stmt->execute([$addressId, $_SESSION['user_id']]);
        $address = $stmt->fetch();
        
        // Get shipping method
        $stmt = $db->prepare("SELECT * FROM shipping_methods WHERE id = ?");
        $stmt->execute([$shippingMethodId]);
        $shipping = $stmt->fetch();
        
        // Get payment method
        $stmt = $db->prepare("SELECT * FROM payment_methods WHERE id = ?");
        $stmt->execute([$paymentMethodId]);
        $payment = $stmt->fetch();
        
        if (!$address || !$shipping || !$payment) {
            $error = 'Data tidak valid';
        } else {
            // Calculate totals
            $shippingCost = $shipping['cost'];
            $taxRate = 0.1; // 10%
            $taxAmount = $cartTotal * $taxRate;
            $totalAmount = $cartTotal - $discount + $shippingCost + $taxAmount;
            
            // Format address
            $shippingAddress = sprintf(
                "%s %s\n%s\n%s%s\n%s, %s %s\n%s\nTelp: %s",
                $address['first_name'],
                $address['last_name'],
                $address['company'] ? $address['company'] . "\n" : '',
                $address['address_line_1'],
                $address['address_line_2'] ? ', ' . $address['address_line_2'] : '',
                $address['city'],
                $address['state'],
                $address['postal_code'],
                $address['country'],
                $address['phone']
            );
            
            try {
                $db->beginTransaction();
                
                // Create order
                $orderNumber = generateOrderNumber();
                $stmt = $db->prepare("
                    INSERT INTO orders (
                        order_number, user_id, status, total_amount, shipping_amount, 
                        tax_amount, discount_amount, payment_method, payment_status, 
                        shipping_address, billing_address, notes
                    ) VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, 'pending', ?, ?, ?)
                ");
                $stmt->execute([
                    $orderNumber,
                    $_SESSION['user_id'],
                    $totalAmount,
                    $shippingCost,
                    $taxAmount,
                    $discount,
                    $payment['name'],
                    $shippingAddress,
                    $shippingAddress,
                    $notes
                ]);
                
                $orderId = $db->lastInsertId();
                
                // Create order items
                foreach ($cartItems as $item) {
                    $product = isLoggedIn() ? $item : $item['product'];
                    $quantity = $item['quantity'];
                    $price = $product['sale_price'] ?? $product['price'];
                    $total = $price * $quantity;
                    
                    $stmt = $db->prepare("
                        INSERT INTO order_items (order_id, product_id, quantity, price, total) 
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$orderId, $product['id'], $quantity, $price, $total]);
                    
                    // Update stock
                    $stmt = $db->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                    $stmt->execute([$quantity, $product['id']]);
                }
                
                // Add order status history
                $stmt = $db->prepare("INSERT INTO order_status_history (order_id, status, notes) VALUES (?, 'pending', 'Order placed')");
                $stmt->execute([$orderId]);
                
                // Update coupon usage if applied
                if ($appliedCoupon) {
                    $stmt = $db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?");
                    $stmt->execute([$appliedCoupon['id']]);
                    
                    $stmt = $db->prepare("INSERT INTO coupon_usage (coupon_id, user_id, order_id, discount_amount) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$appliedCoupon['id'], $_SESSION['user_id'], $orderId, $discount]);
                    
                    unset($_SESSION['applied_coupon']);
                }
                
                // Clear cart
                clearCart();
                
                $db->commit();
                
                // Redirect to order confirmation
                header('Location: ' . SITE_URL . '/order_confirmation.php?order=' . $orderNumber);
                exit;
                
            } catch (Exception $e) {
                $db->rollBack();
                $error = 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.';
                error_log('Checkout error: ' . $e->getMessage());
            }
        }
    }
}

include 'includes/header.php';
?>

<style>
    /* Amazon-Style Checkout */
    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .checkout-title {
        font-size: 1.75rem;
        font-weight: 400;
        color: #0f1111;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #ddd;
    }
    
    .checkout-step {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 15px;
        overflow: hidden;
    }
    
    .checkout-step-header {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        background: #f0f2f2;
        border-bottom: 1px solid #ddd;
    }
    
    .step-number {
        width: 28px;
        height: 28px;
        background: #232f3e;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
        margin-right: 12px;
    }
    
    .step-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f1111;
        margin: 0;
    }
    
    .checkout-step-body {
        padding: 20px;
    }
    
    /* Address Cards */
    .address-option {
        border: 2px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }
    
    .address-option:hover {
        border-color: #c9c9c9;
    }
    
    .address-option.selected {
        border-color: #e77600;
        background: #fef8f2;
    }
    
    .address-option input[type="radio"] {
        position: absolute;
        top: 15px;
        left: 15px;
    }
    
    .address-content {
        margin-left: 30px;
    }
    
    .address-name {
        font-weight: 700;
        color: #0f1111;
        margin-bottom: 5px;
    }
    
    .address-detail {
        color: #565959;
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    .address-badge {
        display: inline-block;
        background: #232f3e;
        color: #fff;
        padding: 2px 8px;
        border-radius: 3px;
        font-size: 0.7rem;
        font-weight: 700;
        margin-left: 8px;
    }
    
    /* Shipping Options */
    .shipping-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 8px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .shipping-option:hover {
        border-color: #c9c9c9;
    }
    
    .shipping-option.selected {
        border-color: #e77600;
        background: #fef8f2;
    }
    
    .shipping-option input[type="radio"] {
        margin-right: 12px;
    }
    
    .shipping-info {
        flex: 1;
    }
    
    .shipping-name {
        font-weight: 600;
        color: #0f1111;
    }
    
    .shipping-estimate {
        font-size: 0.85rem;
        color: #007600;
    }
    
    .shipping-price {
        font-weight: 700;
        color: #0f1111;
        font-size: 1rem;
    }
    
    .shipping-price.free {
        color: #007600;
    }
    
    /* Payment Options */
    .payment-group {
        margin-bottom: 20px;
    }
    
    .payment-group-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: #565959;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
        padding-bottom: 5px;
        border-bottom: 1px solid #eee;
    }
    
    .payment-option {
        display: flex;
        align-items: center;
        padding: 10px 12px;
        border: 2px solid #ddd;
        border-radius: 8px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .payment-option:hover {
        border-color: #c9c9c9;
    }
    
    .payment-option.selected {
        border-color: #e77600;
        background: #fef8f2;
    }
    
    .payment-option input[type="radio"] {
        margin-right: 12px;
    }
    
    .payment-name {
        font-weight: 500;
        color: #0f1111;
    }
    
    /* Order Summary Sidebar */
    .order-summary {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        position: sticky;
        top: 100px;
    }
    
    .summary-header {
        background: #f0f2f2;
        padding: 15px 20px;
        border-bottom: 1px solid #ddd;
    }
    
    .summary-header h5 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f1111;
    }
    
    .summary-body {
        padding: 20px;
    }
    
    .summary-item {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .summary-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .summary-item-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
        margin-right: 12px;
        border: 1px solid #ddd;
    }
    
    .summary-item-details {
        flex: 1;
    }
    
    .summary-item-name {
        font-size: 0.85rem;
        color: #0f1111;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .summary-item-qty {
        font-size: 0.8rem;
        color: #565959;
    }
    
    .summary-item-price {
        font-weight: 700;
        color: #0f1111;
        white-space: nowrap;
    }
    
    .summary-divider {
        border-top: 1px solid #ddd;
        margin: 15px 0;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .summary-row.total {
        font-size: 1.1rem;
        font-weight: 700;
        color: #b12704;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #ddd;
    }
    
    /* Amazon Button */
    .btn-amazon {
        background: linear-gradient(to bottom, #f7dfa5, #f0c14b);
        border: 1px solid #a88734;
        border-radius: 8px;
        color: #111;
        font-weight: 600;
        padding: 12px 20px;
        width: 100%;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }
    
    .btn-amazon:hover {
        background: linear-gradient(to bottom, #f5d78e, #eeb933);
    }
    
    .btn-amazon:active {
        background: linear-gradient(to bottom, #f0c14b, #e5a800);
    }
    
    .btn-add-address {
        background: #fff;
        border: 1px solid #888c8c;
        border-radius: 8px;
        color: #0f1111;
        padding: 8px 15px;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .btn-add-address:hover {
        background: #f7fafa;
    }
    
    .security-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 15px;
        color: #565959;
        font-size: 0.8rem;
    }
    
    .security-badge i {
        color: #007600;
        margin-right: 5px;
    }
    
    /* Notes */
    .notes-textarea {
        width: 100%;
        border: 1px solid #888c8c;
        border-radius: 4px;
        padding: 10px;
        font-size: 0.9rem;
        resize: vertical;
    }
    
    .notes-textarea:focus {
        border-color: #e77600;
        outline: none;
        box-shadow: 0 0 0 3px rgba(231, 118, 0, 0.2);
    }
</style>

<div class="checkout-container my-4">
    <h1 class="checkout-title">Checkout</h1>
    
    <?php if ($error): ?>
    <div class="alert alert-danger mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <?= csrfInput() ?>
        
        <div class="row g-4">
            <!-- Left Column - Steps -->
            <div class="col-lg-8">
                
                <!-- Step 1: Shipping Address -->
                <div class="checkout-step">
                    <div class="checkout-step-header">
                        <span class="step-number">1</span>
                        <h3 class="step-title">Alamat Pengiriman</h3>
                    </div>
                    <div class="checkout-step-body">
                        <?php if (empty($addresses)): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Anda belum memiliki alamat tersimpan.
                        </div>
                        <button type="button" class="btn-add-address" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="fas fa-plus me-2"></i>Tambah Alamat Baru
                        </button>
                        <?php else: ?>
                        <div class="row">
                            <?php foreach ($addresses as $addr): ?>
                            <div class="col-md-6 mb-2">
                                <label class="address-option <?= $addr['is_default'] ? 'selected' : '' ?>" for="addr<?= $addr['id'] ?>">
                                    <input type="radio" name="address_id" id="addr<?= $addr['id'] ?>" value="<?= $addr['id'] ?>" <?= $addr['is_default'] ? 'checked' : '' ?> onchange="selectOption(this, 'address-option')">
                                    <div class="address-content">
                                        <div class="address-name">
                                            <?= htmlspecialchars($addr['first_name'] . ' ' . $addr['last_name']) ?>
                                            <?php if ($addr['is_default']): ?>
                                            <span class="address-badge">Default</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="address-detail">
                                            <?= htmlspecialchars($addr['address_line_1']) ?><br>
                                            <?= htmlspecialchars($addr['city'] . ', ' . $addr['state'] . ' ' . $addr['postal_code']) ?><br>
                                            <?= htmlspecialchars($addr['phone']) ?>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="btn-add-address mt-2" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="fas fa-plus me-1"></i>Tambah Alamat Baru
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Step 2: Shipping Method -->
                <div class="checkout-step">
                    <div class="checkout-step-header">
                        <span class="step-number">2</span>
                        <h3 class="step-title">Metode Pengiriman</h3>
                    </div>
                    <div class="checkout-step-body">
                        <?php foreach ($shippingMethods as $index => $method): ?>
                        <label class="shipping-option" for="ship<?= $method['id'] ?>">
                            <input type="radio" name="shipping_method" id="ship<?= $method['id'] ?>" value="<?= $method['id'] ?>" data-cost="<?= $method['cost'] ?>" onchange="selectShipping(this)">
                            <div class="shipping-info">
                                <div class="shipping-name"><?= htmlspecialchars($method['name']) ?></div>
                                <div class="shipping-estimate"><?= htmlspecialchars($method['estimated_days']) ?></div>
                            </div>
                            <span class="shipping-price <?= $method['cost'] == 0 ? 'free' : '' ?>">
                                <?= $method['cost'] > 0 ? formatRupiah($method['cost']) : 'GRATIS' ?>
                            </span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Step 3: Payment Method -->
                <div class="checkout-step">
                    <div class="checkout-step-header">
                        <span class="step-number">3</span>
                        <h3 class="step-title">Metode Pembayaran</h3>
                    </div>
                    <div class="checkout-step-body">
                        <?php 
                        $paymentGroups = [];
                        foreach ($paymentMethods as $pm) {
                            $paymentGroups[$pm['type']][] = $pm;
                        }
                        ?>
                        
                        <?php foreach ($paymentGroups as $type => $methods): ?>
                        <div class="payment-group">
                            <div class="payment-group-title"><?= str_replace('_', ' ', strtoupper($type)) ?></div>
                            <?php foreach ($methods as $method): ?>
                            <label class="payment-option" for="pay<?= $method['id'] ?>">
                                <input type="radio" name="payment_method" id="pay<?= $method['id'] ?>" value="<?= $method['id'] ?>" data-type="<?= $method['type'] ?>" onchange="selectOption(this, 'payment-option')">
                                <span class="payment-name"><?= htmlspecialchars($method['name']) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Step 4: Notes (Optional) -->
                <div class="checkout-step">
                    <div class="checkout-step-header">
                        <span class="step-number">4</span>
                        <h3 class="step-title">Catatan Pesanan <small style="font-weight: 400; color: #565959;">(Opsional)</small></h3>
                    </div>
                    <div class="checkout-step-body">
                        <textarea name="notes" class="notes-textarea" rows="3" placeholder="Catatan untuk penjual..."></textarea>
                    </div>
                </div>
                
            </div>
            
            <!-- Right Column - Order Summary -->
            <div class="col-lg-4">
                <div class="order-summary">
                    <div class="summary-header">
                        <h5>Ringkasan Pesanan</h5>
                    </div>
                    <div class="summary-body">
                        <!-- Items -->
                        <div style="max-height: 250px; overflow-y: auto;">
                            <?php foreach ($cartItems as $item): 
                                $product = isLoggedIn() ? $item : $item['product'];
                                $quantity = $item['quantity'];
                                $price = $product['sale_price'] ?? $product['price'];
                            ?>
                            <div class="summary-item">
                                <img src="<?= getProductImage($product['image']) ?>" alt="" class="summary-item-img">
                                <div class="summary-item-details">
                                    <div class="summary-item-name"><?= htmlspecialchars($product['name']) ?></div>
                                    <div class="summary-item-qty">Qty: <?= $quantity ?></div>
                                </div>
                                <div class="summary-item-price"><?= formatRupiah($price * $quantity) ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="summary-divider"></div>
                        
                        <!-- Totals -->
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span><?= formatRupiah($cartTotal) ?></span>
                        </div>
                        <?php if ($discount > 0): ?>
                        <div class="summary-row">
                            <span>Diskon</span>
                            <span style="color: #007600;">-<?= formatRupiah($discount) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="summary-row">
                            <span>Ongkos Kirim</span>
                            <span id="shippingDisplay">-</span>
                        </div>
                        <div class="summary-row">
                            <span>Pajak (10%)</span>
                            <span><?= formatRupiah($cartTotal * 0.1) ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="grandTotal"><?= formatRupiah($cartTotal - $discount + ($cartTotal * 0.1)) ?></span>
                        </div>
                        
                        <button type="submit" class="btn-amazon mt-4">
                            Buat Pesanan
                        </button>
                        
                        <div class="security-badge">
                            <i class="fas fa-lock"></i>
                            Pembayaran aman & terenkripsi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Alamat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addAddressForm">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Depan *</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Belakang *</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Telepon *</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat *</label>
                            <input type="text" name="address_line_1" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kota *</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Provinsi *</label>
                            <input type="text" name="state" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kode Pos *</label>
                            <input type="text" name="postal_code" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe</label>
                            <select name="type" class="form-select">
                                <option value="home">Rumah</option>
                                <option value="work">Kantor</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="is_default" class="form-check-input" id="isDefault">
                                <label class="form-check-label" for="isDefault">Jadikan alamat utama</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Select option and highlight
function selectOption(radio, optionClass) {
    // Remove selected class from all options of this type
    document.querySelectorAll('.' + optionClass).forEach(opt => {
        opt.classList.remove('selected');
    });
    // Add selected to parent
    radio.closest('.' + optionClass).classList.add('selected');
}

// Select shipping and update total
function selectShipping(radio) {
    // Highlight selection
    document.querySelectorAll('.shipping-option').forEach(opt => {
        opt.classList.remove('selected');
    });
    radio.closest('.shipping-option').classList.add('selected');
    
    // Update shipping display and grand total
    const cost = parseFloat(radio.dataset.cost);
    document.getElementById('shippingDisplay').textContent = cost > 0 ? formatRupiah(cost) : 'GRATIS';
    updateGrandTotal(cost);
}

// Update grand total
function updateGrandTotal(shippingCost) {
    const subtotal = <?= $cartTotal ?>;
    const discount = <?= $discount ?>;
    const tax = subtotal * 0.1;
    const total = subtotal - discount + shippingCost + tax;
    document.getElementById('grandTotal').textContent = formatRupiah(total);
}

// Add address form submission
document.getElementById('addAddressForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('action', 'add');
    
    fetch(SITE_URL + '/api/address.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
