<?php
/**
 * Shopping Cart Page
 * TeWuNeed E-Commerce Website
 */

require_once 'includes/functions.php';

$pageTitle = 'Keranjang Belanja';
$cartItems = getCartItems();
$cartTotal = getCartTotal();

include 'includes/header.php';
?>

<style>
    /* ========== PREMIUM AESTHETIC CART PAGE ========== */
    
    /* Page Background with Gradient */
    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e8f0fe 50%, #f0f4ff 100%);
        min-height: 100vh;
    }
    
    /* Premium Page Header */
    .cart-page-header {
        background: linear-gradient(135deg, #1a237e 0%, #283593 50%, #3949ab 100%);
        padding: 40px 0;
        position: relative;
        overflow: hidden;
    }
    
    .cart-page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: -50%;
        width: 200%;
        height: 100%;
        background: radial-gradient(ellipse at center, rgba(255, 179, 0, 0.08) 0%, transparent 50%);
    }
    
    .cart-page-title {
        color: #ffffff;
        font-size: 2.2rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    
    .cart-page-subtitle {
        color: rgba(255,255,255,0.8);
        margin: 8px 0 0;
        font-size: 1rem;
    }
    
    /* Cart Container */
    .cart-container {
        padding: 40px 0 60px;
    }
    
    /* Premium Cart Card */
    .cart-card {
        background: rgba(255,255,255,0.95);
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 10px 40px rgba(26, 35, 126, 0.08);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.8);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }
    
    .cart-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #FFD54F 0%, #FFB300 50%, #FF8F00 100%);
    }
    
    /* Cart Table Styling */
    .cart-table-wrapper {
        overflow-x: auto;
    }
    
    .cart-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .cart-table thead th {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #1a1a2e;
        font-weight: 600;
        padding: 16px 20px;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border: none;
    }
    
    .cart-table thead th:first-child {
        border-radius: 12px 0 0 12px;
    }
    
    .cart-table thead th:last-child {
        border-radius: 0 12px 12px 0;
    }
    
    .cart-table tbody tr {
        transition: all 0.3s ease;
    }
    
    .cart-table tbody tr:hover {
        background: rgba(26, 35, 126, 0.02);
    }
    
    .cart-table tbody td {
        padding: 24px 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    
    /* Product Info in Cart */
    .cart-product-img {
        width: 100px;
        height: 100px;
        object-fit: contain;
        border-radius: 16px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
    }
    
    .cart-product-img:hover {
        transform: scale(1.05);
    }
    
    .cart-product-img-fallback {
        width: 100px;
        height: 100px;
        border-radius: 16px;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 2rem;
    }
    
    .cart-product-name {
        font-size: 1.05rem;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 6px;
        line-height: 1.4;
    }
    
    .cart-product-stock {
        font-size: 0.85rem;
        color: #10b981;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .cart-product-stock::before {
        content: '●';
        font-size: 0.6rem;
    }
    
    /* Premium Price Display */
    .cart-price {
        font-size: 1.15rem;
        font-weight: 700;
        background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .cart-price-original {
        font-size: 0.9rem;
        color: #94a3b8;
        text-decoration: line-through;
    }
    
    /* Premium Quantity Control */
    .qty-control {
        display: flex;
        align-items: center;
        gap: 0;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        border-radius: 14px;
        padding: 4px;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .qty-btn {
        width: 38px;
        height: 38px;
        border: none;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 10px;
        font-size: 1.2rem;
        font-weight: 600;
        color: #1a237e;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .qty-btn:hover {
        background: linear-gradient(135deg, #FFD54F 0%, #FFB300 100%);
        color: #0d1333;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(255, 179, 0, 0.3);
    }
    
    .qty-input {
        width: 50px;
        text-align: center;
        font-weight: 700;
        font-size: 1rem;
        border: none;
        background: transparent;
        color: #1a1a2e;
    }
    
    .qty-input:focus {
        outline: none;
    }
    
    /* Subtotal */
    .cart-subtotal {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a237e;
    }
    
    /* Remove Button */
    .btn-remove {
        width: 40px;
        height: 40px;
        border: none;
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        border-radius: 12px;
        color: #ef4444;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-remove:hover {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #fff;
        transform: scale(1.1);
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
    }
    
    /* Cart Actions */
    .cart-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px dashed #e2e8f0;
    }
    
    .btn-continue {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        background: rgba(26, 35, 126, 0.08);
        border: 2px solid transparent;
        border-radius: 14px;
        color: #1a237e;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .btn-continue:hover {
        background: rgba(26, 35, 126, 0.15);
        border-color: #1a237e;
        transform: translateX(-5px);
        color: #1a237e;
    }
    
    .btn-clear {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        background: transparent;
        border: 2px solid #fecaca;
        border-radius: 14px;
        color: #ef4444;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-clear:hover {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border-color: transparent;
        color: #fff;
        transform: scale(1.02);
    }
    
    /* ========== PREMIUM ORDER SUMMARY ========== */
    .summary-card {
        background: linear-gradient(135deg, #1a237e 0%, #283593 50%, #3949ab 100%);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(26, 35, 126, 0.25);
        position: sticky;
        top: 100px;
    }
    
    .summary-header {
        padding: 24px 28px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .summary-header h5 {
        color: #fff;
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
    }
    
    .summary-body {
        padding: 28px;
    }
    
    /* Coupon Input */
    .coupon-input-group {
        display: flex;
        gap: 10px;
    }
    
    .coupon-input-group input {
        flex: 1;
        padding: 14px 18px;
        border: 2px solid rgba(255,255,255,0.2);
        border-radius: 12px;
        background: rgba(255,255,255,0.1);
        color: #fff;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    
    .coupon-input-group input::placeholder {
        color: rgba(255,255,255,0.5);
    }
    
    .coupon-input-group input:focus {
        outline: none;
        border-color: #FFB300;
        background: rgba(255,255,255,0.15);
    }
    
    .coupon-input-group button {
        padding: 14px 20px;
        background: rgba(255,255,255,0.2);
        border: none;
        border-radius: 12px;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .coupon-input-group button:hover {
        background: linear-gradient(135deg, #FFD54F 0%, #FFB300 100%);
        color: #0d1333;
        transform: scale(1.05);
    }
    
    /* Price Rows */
    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .price-row:last-of-type {
        border-bottom: none;
    }
    
    .price-label {
        color: rgba(255,255,255,0.8);
        font-size: 0.95rem;
    }
    
    .price-value {
        color: #fff;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .price-row.total {
        padding: 20px 0;
        margin-top: 15px;
        border-top: 2px solid rgba(255,255,255,0.2);
        border-bottom: none;
    }
    
    .price-row.total .price-label {
        color: #fff;
        font-size: 1.1rem;
        font-weight: 600;
    }
    
    .price-row.total .price-value {
        font-size: 1.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #FFD54F 0%, #FFB300 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Checkout Button */
    .btn-checkout {
        display: block;
        width: 100%;
        padding: 18px 24px;
        background: linear-gradient(135deg, #FFD54F 0%, #FFB300 50%, #FF8F00 100%);
        border: none;
        border-radius: 16px;
        color: #0d1333;
        font-size: 1.1rem;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(255, 179, 0, 0.35);
        margin-top: 20px;
    }
    
    .btn-checkout:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(255, 179, 0, 0.45);
        filter: brightness(1.05);
        color: #0d1333;
    }
    
    /* Security Note */
    .security-note {
        text-align: center;
        color: rgba(255,255,255,0.6);
        font-size: 0.85rem;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .security-note i {
        color: #10b981;
    }
    
    /* ========== EMPTY CART ========== */
    .empty-cart {
        text-align: center;
        padding: 80px 40px;
        background: rgba(255,255,255,0.95);
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(26, 35, 126, 0.08);
    }
    
    .empty-cart-icon {
        width: 120px;
        height: 120px;
        margin: 0 auto 30px;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #94a3b8;
    }
    
    .empty-cart h4 {
        color: #1a1a2e;
        font-weight: 700;
        font-size: 1.8rem;
        margin-bottom: 12px;
    }
    
    .empty-cart p {
        color: #64748b;
        font-size: 1.05rem;
        margin-bottom: 30px;
    }
    
    .btn-start-shopping {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 16px 36px;
        background: linear-gradient(135deg, #FFD54F 0%, #FFB300 50%, #FF8F00 100%);
        border-radius: 16px;
        color: #0d1333;
        font-weight: 700;
        font-size: 1.05rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(255, 179, 0, 0.3);
    }
    
    .btn-start-shopping:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255, 179, 0, 0.4);
        color: #0d1333;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .summary-card {
            position: static;
            margin-top: 30px;
        }
    }
    
    @media (max-width: 768px) {
        .cart-page-header {
            padding: 30px 0;
        }
        
        .cart-page-title {
            font-size: 1.6rem;
        }
        
        .cart-card {
            padding: 20px;
            border-radius: 16px;
        }
        
        .cart-product-img {
            width: 80px;
            height: 80px;
        }
        
        .qty-control {
            border-radius: 10px;
        }
        
        .qty-btn {
            width: 32px;
            height: 32px;
            font-size: 1rem;
        }
    }
</style>

<!-- Page Header -->
<div class="cart-page-header">
    <div class="container">
        <h1 class="cart-page-title">Keranjang Belanja</h1>
        <p class="cart-page-subtitle"><?= count($cartItems) ?> produk dalam keranjang</p>
    </div>
</div>

<div class="container mb-5">
    <?php if (empty($cartItems)): ?>
    <div class="cart-card">
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h4>Keranjang Anda Kosong</h4>
            <p>Belum ada produk di keranjang Anda. Ayo mulai belanja!</p>
            <a href="<?= SITE_URL ?>/products.php" class="btn-start-shopping">
                Mulai Belanja
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    <?php else: ?>
    
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="cart-card">
                <div class="cart-table-wrapper">
                <table class="table cart-table" id="cartTable">
                    <thead>
                        <tr>
                            <th style="min-width: 200px;">Produk</th>
                            <th class="text-center" style="min-width: 100px;">Harga</th>
                            <th class="text-center" style="min-width: 120px;">Jumlah</th>
                            <th class="text-center" style="min-width: 100px;">Subtotal</th>
                            <th class="text-center" style="min-width: 50px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): 
                            $product = isLoggedIn() ? $item : $item['product'];
                            $quantity = isLoggedIn() ? $item['quantity'] : $item['quantity'];
                            $price = $product['sale_price'] ?? $product['price'];
                            $subtotal = $price * $quantity;
                            $imgUrl = getProductImage($product['image']);
                        ?>
                        <tr data-product-id="<?= $product['id'] ?>">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= $imgUrl ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="cart-product-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="cart-product-img-fallback" style="display: none;"><i class="fas fa-box"></i></div>
                                    <div>
                                        <div class="cart-product-name"><?= htmlspecialchars($product['name']) ?></div>
                                        <div class="cart-product-stock">Stok: <?= $product['stock_quantity'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if ($product['sale_price']): ?>
                                <div class="cart-price"><?= formatRupiah($product['sale_price']) ?></div>
                                <div class="cart-price-original"><?= formatRupiah($product['price']) ?></div>
                                <?php else: ?>
                                <div class="cart-price" style="color: #1e40af;"><?= formatRupiah($product['price']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="qty-control">
                                    <button class="qty-btn" type="button" onclick="updateQuantity(<?= $product['id'] ?>, -1)">−</button>
                                    <input type="number" class="qty-input" value="<?= $quantity ?>" min="1" max="<?= $product['stock_quantity'] ?>" data-product-id="<?= $product['id'] ?>" onchange="setQuantity(<?= $product['id'] ?>, this.value)">
                                    <button class="qty-btn" type="button" onclick="updateQuantity(<?= $product['id'] ?>, 1)">+</button>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="cart-subtotal subtotal" data-price="<?= $price ?>"><?= formatRupiah($subtotal) ?></span>
                            </td>
                            <td class="text-center">
                                <button class="btn-remove" onclick="removeFromCart(<?= $product['id'] ?>)" title="Hapus">
                                    <i class="fas fa-times"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
            
            <div class="cart-actions">
                <a href="<?= SITE_URL ?>/products.php" class="btn-continue">
                    <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                </a>
                <button class="btn-clear" onclick="clearCart()">
                    <i class="fas fa-trash me-2"></i>Kosongkan Keranjang
                </button>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="summary-card">
                <div class="summary-header">
                    <h5>Ringkasan Pesanan</h5>
                </div>
                <div class="summary-body">
                    <!-- Coupon Code -->
                    <div class="mb-4">
                        <label class="form-label small fw-bold mb-2">Kode Kupon</label>
                        <div class="coupon-input-group">
                            <input type="text" id="couponCode" placeholder="Masukkan kode">
                            <button type="button" onclick="applyCoupon()">Terapkan</button>
                        </div>
                        <div id="couponMessage" class="mt-2"></div>
                    </div>
                    
                    <!-- Price Summary -->
                    <div class="price-row">
                        <span class="price-label">Subtotal</span>
                        <span class="price-value" id="subtotal"><?= formatRupiah($cartTotal) ?></span>
                    </div>
                    <div class="price-row">
                        <span class="price-label">Diskon Kupon</span>
                        <span class="price-value" id="discountAmount" style="color: #22c55e;">-<?= formatRupiah(0) ?></span>
                    </div>
                    <div class="price-row">
                        <span class="price-label">Ongkos Kirim</span>
                        <span class="price-value" id="shippingCost" style="color: #94a3b8; font-size: 0.85rem;">Dihitung saat checkout</span>
                    </div>
                    <div class="price-row total">
                        <span class="price-label">Total</span>
                        <span class="price-value" id="grandTotal"><?= formatRupiah($cartTotal) ?></span>
                    </div>
                    
                    <a href="<?= SITE_URL ?>/checkout.php" class="btn-checkout">
                        Lanjut ke Checkout
                    </a>
                    
                    <div class="security-note">
                        <i class="fas fa-lock me-1"></i>Pembayaran aman & terenkripsi
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php endif; ?>
</div>

<script>
let discount = 0;

function updateQuantity(productId, change) {
    const input = document.querySelector(`input.qty-input[data-product-id="${productId}"]`);
    let newQty = parseInt(input.value) + change;
    const max = parseInt(input.max);
    
    if (newQty < 1) newQty = 1;
    if (newQty > max) newQty = max;
    
    setQuantity(productId, newQty);
}

function setQuantity(productId, quantity) {
    $.ajax({
        url: SITE_URL + '/api/cart.php',
        method: 'POST',
        data: {
            action: 'update',
            product_id: productId,
            quantity: quantity
        },
        success: function(response) {
            if (response.success) {
                // Update input value
                const input = document.querySelector(`input.qty-input[data-product-id="${productId}"]`);
                input.value = quantity;
                
                // Update subtotal
                const row = document.querySelector(`tr[data-product-id="${productId}"]`);
                const price = parseFloat(row.querySelector('.subtotal').dataset.price);
                const subtotal = price * quantity;
                row.querySelector('.subtotal').textContent = formatRupiah(subtotal);
                
                // Update totals
                updateTotals();
                updateCartCount(response.cart_count);
            } else {
                showToast(response.message || 'Gagal memperbarui jumlah', 'error');
            }
        },
        error: function() {
            showToast('Terjadi kesalahan', 'error');
        }
    });
}

function removeFromCart(productId) {
    if (!confirm('Hapus produk ini dari keranjang?')) return;
    
    $.ajax({
        url: SITE_URL + '/api/cart.php',
        method: 'POST',
        data: {
            action: 'remove',
            product_id: productId
        },
        success: function(response) {
            if (response.success) {
                const row = document.querySelector(`tr[data-product-id="${productId}"]`);
                row.remove();
                updateTotals();
                updateCartCount(response.cart_count);
                showToast('Produk dihapus dari keranjang', 'success');
                
                // Reload if cart empty
                if (document.querySelectorAll('#cartTable tbody tr').length === 0) {
                    location.reload();
                }
            }
        }
    });
}

function clearCart() {
    if (!confirm('Kosongkan semua produk dari keranjang?')) return;
    
    $.ajax({
        url: SITE_URL + '/api/cart.php',
        method: 'POST',
        data: { action: 'clear' },
        success: function(response) {
            if (response.success) {
                location.reload();
            }
        }
    });
}

function updateTotals() {
    let subtotal = 0;
    document.querySelectorAll('#cartTable tbody tr').forEach(row => {
        const price = parseFloat(row.querySelector('.subtotal').dataset.price);
        const qty = parseInt(row.querySelector('.qty-input').value);
        subtotal += price * qty;
    });
    
    const grandTotal = subtotal - discount;
    
    document.getElementById('subtotal').textContent = formatRupiah(subtotal);
    document.getElementById('grandTotal').textContent = formatRupiah(grandTotal);
}

function applyCoupon() {
    const code = document.getElementById('couponCode').value;
    if (!code) {
        showToast('Masukkan kode kupon', 'warning');
        return;
    }
    
    $.ajax({
        url: SITE_URL + '/api/coupon.php',
        method: 'POST',
        data: { code: code },
        success: function(response) {
            const msgDiv = document.getElementById('couponMessage');
            if (response.success) {
                discount = response.discount;
                msgDiv.innerHTML = '<small class="text-success"><i class="fas fa-check me-1"></i>' + response.message + '</small>';
                document.getElementById('discountAmount').textContent = '-' + formatRupiah(discount);
                updateTotals();
                showToast('Kupon berhasil diterapkan!', 'success');
            } else {
                msgDiv.innerHTML = '<small class="text-danger"><i class="fas fa-times me-1"></i>' + response.message + '</small>';
            }
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>
