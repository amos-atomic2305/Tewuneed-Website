-- =====================================================
-- DATABASE TEWUNEED - E-COMMERCE FOUNDATION
-- =====================================================
-- Created: 2024
-- Purpose: Complete e-commerce database structure
-- Version: 2.0 - Restructured and Optimized
-- =====================================================

DROP DATABASE IF EXISTS db_tewuneed;
CREATE DATABASE db_tewuneed CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_tewuneed;

-- =====================================================
-- 1. USER MANAGEMENT TABLES
-- =====================================================

-- Main users table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    profile_image VARCHAR(255) DEFAULT 'default-avatar.jpg',
    role ENUM('admin', 'customer') DEFAULT 'customer',
    is_active BOOLEAN DEFAULT TRUE,
    email_verified BOOLEAN DEFAULT FALSE,
    email_verification_token VARCHAR(255),
    password_reset_token VARCHAR(255),
    password_reset_expires TIMESTAMP NULL,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_users_email (email),
    INDEX idx_users_username (username),
    INDEX idx_users_role (role),
    INDEX idx_users_active (is_active)
) ENGINE=InnoDB;

-- User addresses table (for multiple addresses per user)
CREATE TABLE user_addresses (
    address_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address_type ENUM('home', 'work', 'other') DEFAULT 'home',
    recipient_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address_line1 VARCHAR(255) NOT NULL,
    address_line2 VARCHAR(255),
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) DEFAULT 'Indonesia',
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_addresses_user (user_id),
    INDEX idx_user_addresses_default (user_id, is_default)
) ENGINE=InnoDB;

-- Admin accounts (extends users table)
CREATE TABLE admin_accounts (
    admin_id INT PRIMARY KEY,
    department VARCHAR(100),
    position VARCHAR(100),
    access_level ENUM('low', 'medium', 'high', 'super') DEFAULT 'low',
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (admin_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- 2. PRODUCT MANAGEMENT TABLES
-- =====================================================

-- Product categories
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    parent_id INT NULL,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (parent_id) REFERENCES categories(category_id) ON DELETE SET NULL,
    INDEX idx_categories_slug (slug),
    INDEX idx_categories_parent (parent_id),
    INDEX idx_categories_active (is_active)
) ENGINE=InnoDB;

-- Products table
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(12,2) NOT NULL,
    cost_price DECIMAL(12,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    min_stock INT DEFAULT 5,
    weight DECIMAL(8,2) DEFAULT 0,
    dimensions VARCHAR(100),
    sku VARCHAR(100) UNIQUE,
    barcode VARCHAR(100),
    image VARCHAR(255),
    gallery JSON,
    is_active BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    meta_title VARCHAR(255),
    meta_description TEXT,
    average_rating DECIMAL(3,2) DEFAULT 0.00,
    total_ratings INT DEFAULT 0,
    total_sold INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (category_id) REFERENCES categories(category_id),
    INDEX idx_products_category (category_id),
    INDEX idx_products_slug (slug),
    INDEX idx_products_sku (sku),
    INDEX idx_products_active (is_active),
    INDEX idx_products_featured (is_featured),
    INDEX idx_products_stock (stock),
    INDEX idx_products_price (price),
    FULLTEXT idx_products_search (name, description, short_description)
) ENGINE=InnoDB;

-- Product attributes (for variations like size, color, etc.)
CREATE TABLE product_attributes (
    attribute_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('text', 'number', 'select', 'multiselect') DEFAULT 'text',
    is_required BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_attributes_name (name)
) ENGINE=InnoDB;

-- Product attribute values
CREATE TABLE product_attribute_values (
    value_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    attribute_id INT NOT NULL,
    value VARCHAR(255) NOT NULL,
    
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (attribute_id) REFERENCES product_attributes(attribute_id) ON DELETE CASCADE,
    INDEX idx_product_attributes (product_id, attribute_id)
) ENGINE=InnoDB;

-- Product reviews and ratings
CREATE TABLE product_reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    order_id INT,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    title VARCHAR(255),
    review_text TEXT,
    is_approved BOOLEAN DEFAULT FALSE,
    admin_reply TEXT,
    helpful_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_reviews_product (product_id),
    INDEX idx_reviews_user (user_id),
    INDEX idx_reviews_approved (is_approved),
    UNIQUE KEY unique_user_product_review (user_id, product_id)
) ENGINE=InnoDB;

-- =====================================================
-- 3. SHOPPING CART TABLES
-- =====================================================

-- Shopping cart
CREATE TABLE cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    session_id VARCHAR(255) NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    INDEX idx_cart_user (user_id),
    INDEX idx_cart_session (session_id),
    INDEX idx_cart_product (product_id),
    UNIQUE KEY unique_cart_item (user_id, product_id, session_id)
) ENGINE=InnoDB;

-- Wishlist
CREATE TABLE wishlist (
    wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    INDEX idx_wishlist_user (user_id),
    INDEX idx_wishlist_product (product_id),
    UNIQUE KEY unique_wishlist_item (user_id, product_id)
) ENGINE=InnoDB;

-- =====================================================
-- 4. ORDER MANAGEMENT TABLES
-- =====================================================

-- Orders table
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(12,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    final_amount DECIMAL(12,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'IDR',
    
    -- Address information
    shipping_address JSON NOT NULL,
    billing_address JSON,
    
    -- Payment information
    payment_method ENUM('bank_transfer', 'credit_card', 'e_wallet', 'cash_on_delivery', 'qris') NOT NULL,
    payment_status ENUM('pending', 'paid', 'failed', 'refunded', 'partial_refund') DEFAULT 'pending',
    payment_reference VARCHAR(255),
    
    -- Order status
    order_status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'returned') DEFAULT 'pending',
    
    -- Additional information
    notes TEXT,
    admin_notes TEXT,
    tracking_number VARCHAR(100),
    shipped_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    cancelled_at TIMESTAMP NULL,
    cancellation_reason TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    INDEX idx_orders_user (user_id),
    INDEX idx_orders_status (order_status),
    INDEX idx_orders_payment_status (payment_status),
    INDEX idx_orders_date (order_date),
    INDEX idx_orders_number (order_number)
) ENGINE=InnoDB;

-- Order items table
CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_sku VARCHAR(100),
    quantity INT NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    total_price DECIMAL(12,2) NOT NULL,
    product_attributes JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id),
    INDEX idx_order_items_order (order_id),
    INDEX idx_order_items_product (product_id)
) ENGINE=InnoDB;

-- Order status history
CREATE TABLE order_status_history (
    history_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50) NOT NULL,
    changed_by INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(user_id),
    INDEX idx_status_history_order (order_id),
    INDEX idx_status_history_date (created_at)
) ENGINE=InnoDB;

-- =====================================================
-- 5. PAYMENT MANAGEMENT TABLES
-- =====================================================

-- Payment transactions
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method ENUM('bank_transfer', 'credit_card', 'e_wallet', 'cash_on_delivery', 'qris') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'IDR',
    status ENUM('pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    reference_number VARCHAR(255),
    gateway_response JSON,
    payment_date TIMESTAMP NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    INDEX idx_payments_order (order_id),
    INDEX idx_payments_status (status),
    INDEX idx_payments_method (payment_method),
    INDEX idx_payments_transaction (transaction_id)
) ENGINE=InnoDB;

-- =====================================================
-- 6. SHIPPING MANAGEMENT TABLES
-- =====================================================

-- Shipping methods
CREATE TABLE shipping_methods (
    method_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    cost DECIMAL(10,2) NOT NULL,
    free_shipping_threshold DECIMAL(10,2),
    estimated_delivery_days INT,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_shipping_active (is_active),
    INDEX idx_shipping_cost (cost)
) ENGINE=InnoDB;

-- Order shipping details
CREATE TABLE order_shipping (
    shipping_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL UNIQUE,
    method_id INT NOT NULL,
    tracking_number VARCHAR(100),
    carrier VARCHAR(100),
    shipping_cost DECIMAL(10,2) NOT NULL,
    shipped_date TIMESTAMP NULL,
    estimated_delivery TIMESTAMP NULL,
    actual_delivery TIMESTAMP NULL,
    delivery_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (method_id) REFERENCES shipping_methods(method_id),
    INDEX idx_shipping_tracking (tracking_number)
) ENGINE=InnoDB;

-- =====================================================
-- 7. INVENTORY MANAGEMENT TABLES
-- =====================================================

-- Stock movements/mutations
CREATE TABLE stock_movements (
    movement_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    movement_type ENUM('in', 'out', 'adjustment', 'return', 'damaged', 'expired') NOT NULL,
    quantity INT NOT NULL,
    reference_type ENUM('order', 'purchase', 'adjustment', 'return', 'manual') NOT NULL,
    reference_id INT,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(user_id),
    INDEX idx_stock_movements_product (product_id),
    INDEX idx_stock_movements_type (movement_type),
    INDEX idx_stock_movements_date (created_at)
) ENGINE=InnoDB;

-- =====================================================
-- 8. PROMOTION AND DISCOUNT TABLES
-- =====================================================

-- Coupons and discounts
CREATE TABLE coupons (
    coupon_id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    type ENUM('percentage', 'fixed_amount', 'free_shipping') NOT NULL,
    value DECIMAL(10,2) NOT NULL,
    minimum_amount DECIMAL(10,2),
    maximum_discount DECIMAL(10,2),
    usage_limit INT,
    usage_count INT DEFAULT 0,
    user_limit INT DEFAULT 1,
    start_date TIMESTAMP NOT NULL,
    end_date TIMESTAMP NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (created_by) REFERENCES users(user_id),
    INDEX idx_coupons_code (code),
    INDEX idx_coupons_active (is_active),
    INDEX idx_coupons_dates (start_date, end_date)
) ENGINE=InnoDB;

-- Coupon usage tracking
CREATE TABLE coupon_usage (
    usage_id INT AUTO_INCREMENT PRIMARY KEY,
    coupon_id INT NOT NULL,
    user_id INT NOT NULL,
    order_id INT NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL,
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (coupon_id) REFERENCES coupons(coupon_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    INDEX idx_coupon_usage_coupon (coupon_id),
    INDEX idx_coupon_usage_user (user_id)
) ENGINE=InnoDB;

-- =====================================================
-- 9. SYSTEM CONFIGURATION TABLES
-- =====================================================

-- System settings
CREATE TABLE system_settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (updated_by) REFERENCES users(user_id),
    INDEX idx_settings_key (setting_key),
    INDEX idx_settings_public (is_public)
) ENGINE=InnoDB;

-- =====================================================
-- 10. ANALYTICS AND LOGGING TABLES
-- =====================================================

-- Activity logs
CREATE TABLE activity_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    entity_type VARCHAR(100),
    entity_id INT,
    details JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_activity_logs_user (user_id),
    INDEX idx_activity_logs_action (action),
    INDEX idx_activity_logs_date (created_at)
) ENGINE=InnoDB;

-- Product views tracking
CREATE TABLE product_views (
    view_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT,
    session_id VARCHAR(255),
    ip_address VARCHAR(45),
    user_agent TEXT,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_product_views_product (product_id),
    INDEX idx_product_views_user (user_id),
    INDEX idx_product_views_date (viewed_at)
) ENGINE=InnoDB;

-- =====================================================
-- 11. TRIGGERS FOR AUTOMATION
-- =====================================================

-- Trigger to update product rating when review is added/updated
DELIMITER //
CREATE TRIGGER update_product_rating_after_review_insert
AFTER INSERT ON product_reviews
FOR EACH ROW
BEGIN
    DECLARE avg_rating DECIMAL(3,2);
    DECLARE total_count INT;

    SELECT AVG(rating), COUNT(*) INTO avg_rating, total_count
    FROM product_reviews
    WHERE product_id = NEW.product_id AND is_approved = TRUE;

    UPDATE products
    SET average_rating = IFNULL(avg_rating, 0),
        total_ratings = IFNULL(total_count, 0)
    WHERE product_id = NEW.product_id;
END//

CREATE TRIGGER update_product_rating_after_review_update
AFTER UPDATE ON product_reviews
FOR EACH ROW
BEGIN
    DECLARE avg_rating DECIMAL(3,2);
    DECLARE total_count INT;

    IF NEW.rating <> OLD.rating OR NEW.is_approved <> OLD.is_approved THEN
        SELECT AVG(rating), COUNT(*) INTO avg_rating, total_count
        FROM product_reviews
        WHERE product_id = NEW.product_id AND is_approved = TRUE;

        UPDATE products
        SET average_rating = IFNULL(avg_rating, 0),
            total_ratings = IFNULL(total_count, 0)
        WHERE product_id = NEW.product_id;
    END IF;
END//

-- Trigger to log order status changes
CREATE TRIGGER log_order_status_change
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF NEW.order_status <> OLD.order_status THEN
        INSERT INTO order_status_history (order_id, old_status, new_status, changed_by)
        VALUES (NEW.order_id, OLD.order_status, NEW.order_status, NULL);
    END IF;
END//

-- Trigger to update stock when order is placed
CREATE TRIGGER update_stock_after_order
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    UPDATE products
    SET stock = stock - NEW.quantity,
        total_sold = total_sold + NEW.quantity
    WHERE product_id = NEW.product_id;

    INSERT INTO stock_movements (product_id, movement_type, quantity, reference_type, reference_id, notes)
    VALUES (NEW.product_id, 'out', NEW.quantity, 'order', NEW.order_id, CONCAT('Order #', NEW.order_id));
END//

DELIMITER ;

-- =====================================================
-- 12. INITIAL DATA INSERTION
-- =====================================================

-- Insert system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
('store_name', 'Tewuneed', 'string', 'Nama toko/toserba', TRUE),
('store_email', 'info@tewuneed.com', 'string', 'Email kontak toko', TRUE),
('store_phone', '+62-21-1234567', 'string', 'Nomor telepon toko', TRUE),
('store_address', 'Jl. Raya No. 123, Jakarta, Indonesia', 'string', 'Alamat toko', TRUE),
('currency', 'IDR', 'string', 'Mata uang default', FALSE),
('tax_rate', '11', 'number', 'Tarif pajak dalam persen (PPN)', FALSE),
('maintenance_mode', '0', 'boolean', 'Mode maintenance (1=aktif, 0=nonaktif)', FALSE),
('items_per_page', '12', 'number', 'Jumlah produk per halaman', FALSE),
('max_upload_size', '5', 'number', 'Ukuran maksimal upload dalam MB', FALSE),
('email_notifications', '1', 'boolean', 'Aktifkan notifikasi email', FALSE);

-- Insert default admin user
INSERT INTO users (username, password, email, full_name, role, is_active, email_verified) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@tewuneed.com', 'Administrator', 'admin', TRUE, TRUE);

-- Insert admin account details
INSERT INTO admin_accounts (admin_id, department, position, access_level, permissions) VALUES
(1, 'IT', 'System Administrator', 'super', '["all"]');

-- Insert product categories
INSERT INTO categories (name, slug, description, image, sort_order, is_active) VALUES
('Electronics', 'electronics', 'Peralatan elektronik untuk kebutuhan sehari-hari', 'electronics.jpg', 1, TRUE),
('Cosmetics', 'cosmetics', 'Produk kecantikan dan perawatan kulit', 'cosmetics.jpg', 2, TRUE),
('Health & Medicine', 'health-medicine', 'Obat-obatan dan produk kesehatan', 'medicine.jpg', 3, TRUE),
('Sports & Fitness', 'sports-fitness', 'Perlengkapan olahraga dan fitness', 'sports.jpg', 4, TRUE),
('Food & Beverages', 'food-beverages', 'Makanan dan minuman', 'food.jpg', 5, TRUE),
('Home & Garden', 'home-garden', 'Perlengkapan rumah dan taman', 'home.jpg', 6, TRUE),
('Fashion', 'fashion', 'Pakaian dan aksesoris fashion', 'fashion.jpg', 7, TRUE),
('Books & Stationery', 'books-stationery', 'Buku dan alat tulis', 'books.jpg', 8, TRUE);

-- Insert shipping methods
INSERT INTO shipping_methods (name, description, cost, free_shipping_threshold, estimated_delivery_days, is_active, sort_order) VALUES
('Regular Shipping', 'Pengiriman reguler 3-5 hari kerja', 15000, 500000, 4, TRUE, 1),
('Express Shipping', 'Pengiriman cepat 1-2 hari kerja', 30000, 1000000, 2, TRUE, 2),
('Same Day Delivery', 'Pengiriman hari yang sama (area Jakarta)', 50000, NULL, 1, TRUE, 3),
('Free Shipping', 'Gratis ongkir untuk pembelian di atas minimum', 0, 300000, 5, TRUE, 4);

-- Insert product attributes
INSERT INTO product_attributes (name, type, is_required, sort_order) VALUES
('Size', 'select', FALSE, 1),
('Color', 'select', FALSE, 2),
('Weight', 'number', FALSE, 3),
('Material', 'text', FALSE, 4),
('Brand', 'text', FALSE, 5);

-- Insert sample products for Electronics category
INSERT INTO products (category_id, name, slug, description, short_description, price, cost_price, stock, sku, image, is_active, is_featured) VALUES
(1, 'Smartphone Android 128GB', 'smartphone-android-128gb', 'Smartphone Android dengan layar 6.5 inch, RAM 8GB, storage 128GB, kamera 48MP, baterai 4000mAh. Cocok untuk gaming dan fotografi.', 'Smartphone Android RAM 8GB, storage 128GB, kamera 48MP', 3500000, 2800000, 50, 'PHONE-001', 'smartphone.jpg', TRUE, TRUE),
(1, 'Laptop Gaming 15 inch', 'laptop-gaming-15-inch', 'Laptop gaming dengan processor Intel i7, RAM 16GB, SSD 512GB, VGA GTX 1650, layar 15.6 inch Full HD. Perfect untuk gaming dan design.', 'Laptop gaming Intel i7, RAM 16GB, SSD 512GB, VGA GTX 1650', 12500000, 10000000, 25, 'LAPTOP-001', 'laptop.jpg', TRUE, TRUE),
(1, 'Wireless Earbuds Pro', 'wireless-earbuds-pro', 'Earbuds wireless dengan noise cancellation, battery life 24 jam, charging case, water resistant IPX7. Kualitas suara premium.', 'Earbuds wireless noise cancellation, battery 24 jam', 850000, 600000, 100, 'EARBUDS-001', 'earbuds.jpg', TRUE, FALSE),
(1, 'Smart Watch Fitness', 'smart-watch-fitness', 'Smart watch dengan fitur fitness tracking, heart rate monitor, GPS, water resistant, battery 7 hari. Compatible dengan Android dan iOS.', 'Smart watch fitness tracking, heart rate, GPS, battery 7 hari', 1200000, 900000, 75, 'WATCH-001', 'smartwatch.jpg', TRUE, FALSE);

-- Insert sample products for Cosmetics category
INSERT INTO products (category_id, name, slug, description, short_description, price, cost_price, stock, sku, image, is_active, is_featured) VALUES
(2, 'Serum Vitamin C 20%', 'serum-vitamin-c-20', 'Serum brightening dengan 20% vitamin C stabil, alpha arbutin, dan hyaluronic acid untuk mencerahkan dan menghidrasi kulit. Tekstur ringan cepat meresap.', 'Serum vitamin C 20% untuk mencerahkan kulit', 175000, 110000, 90, 'SERUM-001', 'serum-vitamin-c.jpg', TRUE, TRUE),
(2, 'Foundation Full Coverage', 'foundation-full-coverage', 'Foundation dengan coverage tinggi dan tahan lama hingga 16 jam. Formula oil-free, SPF 30, tersedia 12 shade untuk semua warna kulit.', 'Foundation full coverage, tahan 16 jam, SPF 30', 285000, 180000, 60, 'FOUND-001', 'foundation.jpg', TRUE, FALSE),
(2, 'Lipstik Matte Tahan Lama', 'lipstik-matte-tahan-lama', 'Lipstik dengan formula matte yang tahan lama hingga 12 jam, tidak transfer, tersedia 20 warna trendy. Mengandung vitamin E untuk melembabkan.', 'Lipstik matte tahan 12 jam, 20 warna, vitamin E', 95000, 60000, 120, 'LIPSTIK-001', 'lipstik-matte.jpg', TRUE, TRUE);

-- Insert sample products for Health & Medicine category
INSERT INTO products (category_id, name, slug, description, short_description, price, cost_price, stock, sku, image, is_active, is_featured) VALUES
(3, 'Vitamin C 1000mg (30 tablets)', 'vitamin-c-1000mg', 'Suplemen vitamin C 1000mg dengan teknologi time-release untuk penyerapan optimal. Membantu menjaga daya tahan tubuh dan produksi kolagen.', 'Vitamin C 1000mg time-release, 30 tablet', 85000, 55000, 200, 'VIT-C-001', 'vitamin-c.jpg', TRUE, FALSE),
(3, 'Multivitamin Complete', 'multivitamin-complete', 'Multivitamin lengkap dengan 25 vitamin dan mineral esensial. Dosis harian yang tepat untuk menjaga kesehatan optimal. Isi 60 kapsul.', 'Multivitamin 25 vitamin & mineral, 60 kapsul', 125000, 80000, 150, 'MULTI-001', 'multivitamin.jpg', TRUE, TRUE);

-- Insert sample coupons
INSERT INTO coupons (code, name, description, type, value, minimum_amount, usage_limit, start_date, end_date, is_active, created_by) VALUES
('WELCOME10', 'Welcome Discount', 'Diskon 10% untuk member baru', 'percentage', 10.00, 100000, 1000, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), TRUE, 1),
('FREESHIP', 'Free Shipping', 'Gratis ongkir untuk semua pembelian', 'free_shipping', 0.00, 200000, 500, NOW(), DATE_ADD(NOW(), INTERVAL 15 DAY), TRUE, 1),
('SAVE50K', 'Save 50K', 'Hemat Rp 50.000 untuk pembelian minimal Rp 500.000', 'fixed_amount', 50000.00, 500000, 100, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), TRUE, 1);

-- =====================================================
-- 13. VIEWS FOR REPORTING AND ANALYTICS
-- =====================================================

-- View for product summary with category info
CREATE VIEW product_summary AS
SELECT
    p.product_id,
    p.name,
    p.slug,
    p.price,
    p.stock,
    p.average_rating,
    p.total_ratings,
    p.total_sold,
    p.is_active,
    p.is_featured,
    c.name AS category_name,
    c.slug AS category_slug,
    p.created_at
FROM products p
JOIN categories c ON p.category_id = c.category_id;

-- View for order summary with customer info
CREATE VIEW order_summary AS
SELECT
    o.order_id,
    o.order_number,
    o.order_date,
    o.final_amount,
    o.order_status,
    o.payment_status,
    u.full_name AS customer_name,
    u.email AS customer_email,
    COUNT(oi.order_item_id) AS total_items,
    SUM(oi.quantity) AS total_quantity
FROM orders o
JOIN users u ON o.user_id = u.user_id
LEFT JOIN order_items oi ON o.order_id = oi.order_id
GROUP BY o.order_id;

-- View for sales analytics
CREATE VIEW sales_analytics AS
SELECT
    DATE(o.order_date) AS sale_date,
    COUNT(o.order_id) AS total_orders,
    SUM(o.final_amount) AS total_revenue,
    AVG(o.final_amount) AS average_order_value,
    SUM(oi.quantity) AS total_items_sold
FROM orders o
JOIN order_items oi ON o.order_id = oi.order_id
WHERE o.order_status NOT IN ('cancelled', 'returned')
GROUP BY DATE(o.order_date);

-- View for low stock products
CREATE VIEW low_stock_products AS
SELECT
    p.product_id,
    p.name,
    p.sku,
    p.stock,
    p.min_stock,
    c.name AS category_name,
    p.price
FROM products p
JOIN categories c ON p.category_id = c.category_id
WHERE p.stock <= p.min_stock AND p.is_active = TRUE;

-- =====================================================
-- 14. ADDITIONAL INDEXES FOR PERFORMANCE
-- =====================================================

-- Additional indexes for better query performance
CREATE INDEX idx_orders_date_status ON orders(order_date, order_status);
CREATE INDEX idx_order_items_product_quantity ON order_items(product_id, quantity);
CREATE INDEX idx_products_category_active_featured ON products(category_id, is_active, is_featured);
CREATE INDEX idx_products_price_range ON products(price, is_active);
CREATE INDEX idx_reviews_product_approved_rating ON product_reviews(product_id, is_approved, rating);
CREATE INDEX idx_cart_user_session ON cart(user_id, session_id);
CREATE INDEX idx_activity_logs_user_date ON activity_logs(user_id, created_at);
CREATE INDEX idx_stock_movements_product_date ON stock_movements(product_id, created_at);

-- =====================================================
-- 15. STORED PROCEDURES FOR COMMON OPERATIONS
-- =====================================================

-- Procedure to get product details with all related info
DELIMITER //
CREATE PROCEDURE GetProductDetails(IN product_id_param INT)
BEGIN
    SELECT
        p.*,
        c.name AS category_name,
        c.slug AS category_slug,
        AVG(pr.rating) AS avg_rating,
        COUNT(pr.review_id) AS review_count
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.category_id
    LEFT JOIN product_reviews pr ON p.product_id = pr.product_id AND pr.is_approved = TRUE
    WHERE p.product_id = product_id_param
    GROUP BY p.product_id;

    -- Get product attributes
    SELECT
        pa.name AS attribute_name,
        pav.value AS attribute_value
    FROM product_attribute_values pav
    JOIN product_attributes pa ON pav.attribute_id = pa.attribute_id
    WHERE pav.product_id = product_id_param;

    -- Get recent reviews
    SELECT
        pr.*,
        u.full_name AS reviewer_name
    FROM product_reviews pr
    JOIN users u ON pr.user_id = u.user_id
    WHERE pr.product_id = product_id_param AND pr.is_approved = TRUE
    ORDER BY pr.created_at DESC
    LIMIT 5;
END//

-- Procedure to calculate order total
CREATE PROCEDURE CalculateOrderTotal(IN order_id_param INT)
BEGIN
    DECLARE subtotal DECIMAL(12,2) DEFAULT 0;
    DECLARE shipping_cost DECIMAL(10,2) DEFAULT 0;
    DECLARE tax_amount DECIMAL(10,2) DEFAULT 0;
    DECLARE discount_amount DECIMAL(10,2) DEFAULT 0;
    DECLARE final_total DECIMAL(12,2) DEFAULT 0;

    -- Calculate subtotal
    SELECT SUM(total_price) INTO subtotal
    FROM order_items
    WHERE order_id = order_id_param;

    -- Get shipping cost
    SELECT os.shipping_cost INTO shipping_cost
    FROM order_shipping os
    WHERE os.order_id = order_id_param;

    -- Calculate tax (11% PPN)
    SET tax_amount = subtotal * 0.11;

    -- Get discount amount from coupon usage
    SELECT IFNULL(SUM(cu.discount_amount), 0) INTO discount_amount
    FROM coupon_usage cu
    WHERE cu.order_id = order_id_param;

    -- Calculate final total
    SET final_total = subtotal + IFNULL(shipping_cost, 0) + tax_amount - discount_amount;

    -- Update order with calculated amounts
    UPDATE orders
    SET
        total_amount = subtotal,
        shipping_cost = IFNULL(shipping_cost, 0),
        tax_amount = tax_amount,
        discount_amount = discount_amount,
        final_amount = final_total
    WHERE order_id = order_id_param;

    SELECT subtotal, shipping_cost, tax_amount, discount_amount, final_total;
END//

DELIMITER ;

-- =====================================================
-- DATABASE SETUP COMPLETE
-- =====================================================
--
-- This database structure provides:
-- 1. Complete user management with addresses
-- 2. Comprehensive product catalog with categories and attributes
-- 3. Shopping cart and wishlist functionality
-- 4. Full order management with status tracking
-- 5. Payment processing support
-- 6. Shipping management
-- 7. Inventory tracking with stock movements
-- 8. Coupon and discount system
-- 9. Product reviews and ratings
-- 10. Analytics and reporting views
-- 11. Activity logging
-- 12. Performance optimized with proper indexes
-- 13. Automated triggers for data consistency
-- 14. Stored procedures for common operations
--
-- Total Tables: 20+
-- Total Views: 4
-- Total Triggers: 4
-- Total Procedures: 2
-- =====================================================
