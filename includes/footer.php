    </main>
    
    <!-- Professional Footer -->
    <footer class="site-footer">
        <style>
            .site-footer {
                background: linear-gradient(180deg, #0d1333 0%, #1a237e 50%, #283593 100%);
                padding: 70px 0 0;
                font-family: 'Inter', -apple-system, sans-serif;
                position: relative;
                overflow: hidden;
            }
            
            .site-footer::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 1px;
                background: linear-gradient(90deg, transparent, rgba(255, 179, 0, 0.5), transparent);
            }
            
            .site-footer::after {
                content: '';
                position: absolute;
                top: 50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(ellipse at center, rgba(255, 179, 0, 0.03) 0%, transparent 50%);
                pointer-events: none;
            }
            
            .footer-top {
                padding-bottom: 50px;
                border-bottom: 1px solid rgba(255,255,255,0.1);
                position: relative;
                z-index: 1;
            }
            
            .footer-brand {
                font-size: 2rem;
                font-weight: 800;
                margin-bottom: 20px;
                display: inline-block;
            }
            
            .footer-brand .blue { 
                color: #ffffff;
                text-shadow: 0 2px 10px rgba(0,0,0,0.2);
            }
            .footer-brand .yellow { 
                background: linear-gradient(135deg, #FFD54F 0%, #FFB300 50%, #FF8F00 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            
            .footer-desc {
                color: rgba(255,255,255,0.7);
                font-size: 0.95rem;
                line-height: 1.8;
                margin-bottom: 28px;
                max-width: 320px;
            }
            
            .footer-social {
                display: flex;
                gap: 14px;
            }
            
            .social-link {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                background: rgba(255,255,255,0.08);
                border: 1px solid rgba(255,255,255,0.15);
                display: flex;
                align-items: center;
                justify-content: center;
                color: rgba(255,255,255,0.7);
                text-decoration: none;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                font-size: 1.1rem;
                backdrop-filter: blur(4px);
            }
            
            .social-link:hover {
                background: linear-gradient(135deg, #FFD54F 0%, #FFB300 100%);
                border-color: transparent;
                color: #0d1333;
                transform: translateY(-4px);
                box-shadow: 0 8px 25px rgba(255, 179, 0, 0.3);
            }
            
            .footer-heading {
                color: #ffffff;
                font-size: 0.9rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1.5px;
                margin-bottom: 24px;
                position: relative;
                padding-bottom: 14px;
            }
            
            .footer-heading::after {
                content: '';
                position: absolute;
                left: 0;
                bottom: 0;
                width: 40px;
                height: 3px;
                background: linear-gradient(90deg, #FFB300, #FF8F00);
                border-radius: 3px;
            }
            
            .footer-links {
                list-style: none;
                padding: 0;
                margin: 0;
            }
            
            .footer-links li {
                margin-bottom: 14px;
            }
            
            .footer-links a {
                color: rgba(255,255,255,0.7);
                text-decoration: none;
                font-size: 0.95rem;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                position: relative;
            }
            
            .footer-links a::before {
                content: '';
                width: 0;
                height: 2px;
                background: linear-gradient(90deg, #FFB300, transparent);
                position: absolute;
                bottom: -2px;
                left: 0;
                transition: width 0.3s ease;
            }
            
            .footer-links a:hover {
                color: #FFB300;
                transform: translateX(5px);
            }
            
            .footer-links a:hover::before {
                width: 100%;
            }
            
            .footer-contact-item {
                display: flex;
                align-items: flex-start;
                gap: 14px;
                margin-bottom: 18px;
                color: rgba(255,255,255,0.7);
                font-size: 0.95rem;
            }
            
            .footer-contact-icon {
                width: 42px;
                height: 42px;
                border-radius: 10px;
                background: rgba(255, 179, 0, 0.15);
                border: 1px solid rgba(255, 179, 0, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #FFB300;
                flex-shrink: 0;
                transition: all 0.3s ease;
            }
            
            .footer-contact-item:hover .footer-contact-icon {
                background: linear-gradient(135deg, #FFD54F 0%, #FFB300 100%);
                color: #0d1333;
                transform: scale(1.05);
            }
            
            .footer-bottom {
                padding: 35px 0;
                margin-top: 50px;
                background: rgba(0,0,0,0.25);
                backdrop-filter: blur(10px);
                position: relative;
                z-index: 1;
            }
            
            .payment-section, .shipping-section {
                display: flex;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }
            
            .section-label {
                color: rgba(255,255,255,0.5);
                font-size: 0.85rem;
                font-weight: 500;
            }
            
            .payment-badge {
                background: rgba(255,255,255,0.95);
                padding: 8px 16px;
                border-radius: 8px;
                font-size: 0.8rem;
                font-weight: 600;
                color: #1a237e;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
            }
            
            .payment-badge:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            }
            
            .shipping-badge {
                background: linear-gradient(135deg, #FFD54F 0%, #FFB300 50%, #FF8F00 100%);
                padding: 8px 16px;
                border-radius: 8px;
                font-size: 0.8rem;
                font-weight: 700;
                color: #0d1333;
                box-shadow: 0 2px 8px rgba(255, 179, 0, 0.3);
                transition: all 0.3s ease;
            }
            
            .shipping-badge:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(255, 179, 0, 0.4);
            }
            
            .footer-copyright {
                text-align: center;
                padding: 25px 0;
                color: rgba(255,255,255,0.4);
                font-size: 0.9rem;
                background: rgba(0,0,0,0.35);
                position: relative;
                z-index: 1;
            }
        </style>
        
        <div class="container">
            <div class="footer-top">
                <div class="row g-5">
                    <!-- Brand Section -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-brand">
                            <span class="blue">TEWU</span><span class="yellow">NEED</span>
                        </div>
                        <p class="footer-desc">
                            Platform belanja online terpercaya dengan produk berkualitas, harga kompetitif, dan layanan pelanggan terbaik.
                        </p>
                        <div class="footer-social">
                            <a href="#" class="social-link" title="Facebook">f</a>
                            <a href="#" class="social-link" title="Twitter">𝕏</a>
                            <a href="#" class="social-link" title="Instagram">◎</a>
                            <a href="#" class="social-link" title="WhatsApp">✆</a>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6">
                        <h5 class="footer-heading">Menu</h5>
                        <ul class="footer-links">
                            <li><a href="<?= SITE_URL ?>/index.php">Beranda</a></li>
                            <li><a href="<?= SITE_URL ?>/products.php">Produk</a></li>
                            <li><a href="<?= SITE_URL ?>/about.php">Tentang Kami</a></li>
                            <li><a href="<?= SITE_URL ?>/contact.php">Kontak</a></li>
                        </ul>
                    </div>
                    
                    <!-- Customer Service -->
                    <div class="col-lg-2 col-md-6">
                        <h5 class="footer-heading">Bantuan</h5>
                        <ul class="footer-links">
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Pengiriman</a></li>
                            <li><a href="#">Pengembalian</a></li>
                            <li><a href="#">Lacak Pesanan</a></li>
                        </ul>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="col-lg-4 col-md-6">
                        <h5 class="footer-heading">Hubungi Kami</h5>
                        <div class="footer-contact-item">
                        <div class="footer-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>Jl. Contoh No. 123<br>Jakarta, Indonesia 12345</div>
                        </div>
                        <div class="footer-contact-item">
                            <div class="footer-contact-icon"><i class="fas fa-phone"></i></div>
                            <div>+62 21 1234 5678</div>
                        </div>
                        <div class="footer-contact-item">
                            <div class="footer-contact-icon"><i class="fas fa-envelope"></i></div>
                            <div>info@tewuneed.com</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bottom Section -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="payment-section">
                            <span class="section-label">Pembayaran:</span>
                            <span class="payment-badge">VISA</span>
                            <span class="payment-badge">Mastercard</span>
                            <span class="payment-badge">BCA</span>
                            <span class="payment-badge">Mandiri</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="shipping-section justify-content-md-end">
                            <span class="section-label">Pengiriman:</span>
                            <span class="shipping-badge">JNE</span>
                            <span class="shipping-badge">J&T</span>
                            <span class="shipping-badge">SiCepat</span>
                            <span class="shipping-badge">GoSend</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="footer-copyright">
            &copy; <?= date('Y') ?> <?= SITE_NAME ?>. Seluruh hak cipta dilindungi.
        </div>
    </footer>
    
    <!-- jQuery (local fallback) -->
    <script src="<?= SITE_URL ?>/js/lightbox-plus-jquery.min.js"></script>
    
    <!-- Bootstrap JS (Local) -->
    <script src="<?= SITE_URL ?>/js/bootstrap.bundle.min.js"></script>
    
    <!-- Toastify fallback -->
    <script>
        // Toastify fallback - if not loaded, create simple toast
        if (typeof Toastify === 'undefined') {
            window.Toastify = function(options) {
                return {
                    showToast: function() {
                        const toast = document.createElement('div');
                        toast.textContent = options.text;
                        toast.style.cssText = 'position:fixed;top:20px;right:20px;padding:15px 25px;background:#333;color:#fff;border-radius:8px;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.3);animation:fadeIn 0.3s ease;';
                        document.body.appendChild(toast);
                        setTimeout(() => toast.remove(), options.duration || 3000);
                    }
                };
            };
        }
    </script>
    
    <!-- Custom Scripts -->
    <script>
        // Base URL for AJAX calls
        const SITE_URL = '<?= SITE_URL ?>';
        
        // Show toast notification
        function showToast(message, type = 'success') {
            const backgrounds = {
                success: 'linear-gradient(to right, #00b09b, #96c93d)',
                error: 'linear-gradient(to right, #ff416c, #ff4b2b)',
                warning: 'linear-gradient(to right, #f46b45, #eea849)',
                info: 'linear-gradient(to right, #2193b0, #6dd5ed)'
            };
            
            Toastify({
                text: message,
                duration: 3000,
                close: true,
                gravity: 'top',
                position: 'right',
                style: {
                    background: backgrounds[type] || backgrounds.success
                },
                stopOnFocus: true
            }).showToast();
        }
        
        // Add to cart function
        function addToCart(productId, quantity = 1) {
            $.ajax({
                url: SITE_URL + '/api/cart.php',
                method: 'POST',
                data: {
                    action: 'add',
                    product_id: productId,
                    quantity: quantity
                },
                success: function(response) {
                    if (response.success) {
                        showToast('Produk berhasil ditambahkan ke keranjang!', 'success');
                        updateCartCount(response.cart_count);
                    } else {
                        showToast(response.message || 'Gagal menambahkan produk', 'error');
                    }
                },
                error: function() {
                    showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
                }
            });
        }
        
        // Update cart count badge
        function updateCartCount(count) {
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.textContent = count;
                badge.style.display = count > 0 ? 'flex' : 'none';
            } else if (count > 0) {
                const cartBtn = document.querySelector('a[href*="cart.php"]');
                if (cartBtn) {
                    const newBadge = document.createElement('span');
                    newBadge.className = 'cart-badge';
                    newBadge.textContent = count;
                    cartBtn.appendChild(newBadge);
                }
            }
        }
        
        // Toggle wishlist
        function toggleWishlist(productId) {
            $.ajax({
                url: SITE_URL + '/api/wishlist.php',
                method: 'POST',
                data: {
                    action: 'toggle',
                    product_id: productId
                },
                success: function(response) {
                    if (response.success) {
                        const icon = document.querySelector(`.wishlist-btn[data-id="${productId}"] i`);
                        if (icon) {
                            icon.classList.toggle('fas');
                            icon.classList.toggle('far');
                        }
                        showToast(response.message, 'success');
                    } else {
                        if (response.redirect) {
                            window.location.href = SITE_URL + '/login.php';
                        } else {
                            showToast(response.message || 'Gagal memperbarui wishlist', 'error');
                        }
                    }
                },
                error: function() {
                    showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
                }
            });
        }
        
        // Format currency
        function formatRupiah(number) {
            return 'Rp' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
    </script>
    
    <?php if (isset($extraJs)): ?>
        <?php foreach ($extraJs as $js): ?>
        <script src="<?= SITE_URL ?>/js/<?= $js ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
