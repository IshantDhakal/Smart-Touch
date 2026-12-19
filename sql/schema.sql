-- ============================================
-- Smart Touch (Simple Marketplace) Database
-- ============================================

CREATE DATABASE IF NOT EXISTS smart_touch CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_touch;

-- ---------- USERS ----------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------- CATEGORIES ----------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
);

-- ---------- PRODUCTS ----------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255) DEFAULT 'no-image.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ---------- CART (persisted per logged in user) ----------
CREATE TABLE cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- ---------- WISHLIST ----------
CREATE TABLE wishlist_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist_item (user_id, product_id)
);

-- ---------- ORDERS ----------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_address VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------- ORDER ITEMS ----------
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================
-- SEED DATA
-- ============================================

-- No default admin account is seeded. To create one:
--   1. Register a normal account at /register.php
--   2. Then run: UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
-- See README.md for details.

INSERT INTO categories (name, slug) VALUES
('Electronics', 'electronics'),
('Fashion', 'fashion'),
('Home & Kitchen', 'home-kitchen'),
('Mobiles', 'mobiles'),
('Beauty', 'beauty');

INSERT INTO products (category_id, name, slug, description, price, discount_price, stock, image) VALUES
(4, 'Redmi Note 13 Smartphone', 'redmi-note-13', '128GB storage, 6GB RAM, 108MP camera, long battery life.', 28999.00, 25999.00, 25, 'no-image.png'),
(1, 'Wireless Bluetooth Earbuds', 'wireless-earbuds', 'Noise cancelling earbuds with 24hr battery backup.', 3499.00, 1999.00, 60, 'no-image.png'),
(3, 'Non-Stick Cookware Set (5pcs)', 'cookware-set', 'Durable non-stick cookware set for everyday cooking.', 4999.00, 3499.00, 15, 'no-image.png'),
(2, 'Men Casual Jacket', 'men-casual-jacket', 'Warm winter jacket, water resistant, unisex fit.', 2999.00, 1799.00, 40, 'no-image.png'),
(5, 'Organic Face Wash Combo', 'face-wash-combo', 'Pack of 3 herbal face wash for all skin types.', 1200.00, 799.00, 100, 'no-image.png'),
(1, 'Smart LED TV 43 inch', 'smart-led-tv-43', 'Full HD Smart TV with built-in apps and voice remote.', 45999.00, 39999.00, 10, 'no-image.png'),
(4, 'Type-C Fast Charger 33W', 'fast-charger-33w', 'Original fast charger compatible with most Android phones.', 1499.00, 899.00, 80, 'no-image.png'),
(2, 'Women Handbag', 'women-handbag', 'Trendy PU leather handbag, spacious and stylish.', 2499.00, 1499.00, 30, 'no-image.png');
