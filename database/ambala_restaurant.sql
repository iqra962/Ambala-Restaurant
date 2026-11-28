-- =====================================================================
-- AMBALA RESTAURANT - COMPLETE DATABASE SCHEMA
-- Database: ambala_restaurant
-- Engine: InnoDB | Charset: utf8mb4
-- =====================================================================

CREATE DATABASE IF NOT EXISTS ambala_restaurant
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ambala_restaurant;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- TABLE: users  (customer accounts)
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(120)  NOT NULL,
    email         VARCHAR(150)  NOT NULL UNIQUE,
    phone         VARCHAR(20)   NOT NULL,
    password_hash VARCHAR(255)  NOT NULL,
    address       VARCHAR(255)  DEFAULT NULL,
    profile_image VARCHAR(255)  DEFAULT NULL,
    status        ENUM('active','blocked') NOT NULL DEFAULT 'active',
    created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: admins  (staff / dashboard access)
-- ---------------------------------------------------------------------
CREATE TABLE admins (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(120) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('super_admin','manager','staff') NOT NULL DEFAULT 'staff',
    avatar        VARCHAR(255) DEFAULT NULL,
    last_login    DATETIME DEFAULT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: categories  (menu categories)
-- ---------------------------------------------------------------------
CREATE TABLE categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    slug        VARCHAR(120) NOT NULL UNIQUE,
    icon        VARCHAR(100) DEFAULT NULL,
    sort_order  INT DEFAULT 0,
    status      ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: menu  (food items)
-- ---------------------------------------------------------------------
CREATE TABLE menu (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id   INT UNSIGNED NOT NULL,
    name          VARCHAR(150) NOT NULL,
    slug          VARCHAR(180) NOT NULL UNIQUE,
    description   TEXT,
    price         DECIMAL(10,2) NOT NULL,
    image         VARCHAR(255) DEFAULT NULL,
    calories      INT DEFAULT NULL,
    prep_time     VARCHAR(30) DEFAULT NULL,
    diet_type     ENUM('veg','non_veg') NOT NULL DEFAULT 'veg',
    spice_level   ENUM('mild','medium','hot') DEFAULT 'mild',
    is_popular    TINYINT(1) DEFAULT 0,
    is_new        TINYINT(1) DEFAULT 0,
    is_special    TINYINT(1) DEFAULT 0,
    rating        DECIMAL(2,1) DEFAULT 0.0,
    stock_status  ENUM('in_stock','out_of_stock') DEFAULT 'in_stock',
    status        ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_menu_category (category_id),
    INDEX idx_menu_diet (diet_type)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: gallery
-- ---------------------------------------------------------------------
CREATE TABLE gallery (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150) DEFAULT NULL,
    image       VARCHAR(255) NOT NULL,
    category    VARCHAR(100) DEFAULT 'general',
    sort_order  INT DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: blogs
-- ---------------------------------------------------------------------
CREATE TABLE blogs (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id      INT UNSIGNED DEFAULT NULL,
    title         VARCHAR(200) NOT NULL,
    slug          VARCHAR(220) NOT NULL UNIQUE,
    excerpt       VARCHAR(300) DEFAULT NULL,
    content       LONGTEXT NOT NULL,
    cover_image   VARCHAR(255) DEFAULT NULL,
    status        ENUM('draft','published') DEFAULT 'published',
    published_at  DATETIME DEFAULT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: reviews  (menu item reviews)
-- ---------------------------------------------------------------------
CREATE TABLE reviews (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    menu_id     INT UNSIGNED NOT NULL,
    rating      TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment     TEXT,
    status      ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: testimonials  (site-wide guest testimonials, curated by admin)
-- ---------------------------------------------------------------------
CREATE TABLE testimonials (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    designation VARCHAR(150) DEFAULT NULL,
    photo       VARCHAR(255) DEFAULT NULL,
    message     TEXT NOT NULL,
    rating      TINYINT UNSIGNED DEFAULT 5,
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: coupons
-- ---------------------------------------------------------------------
CREATE TABLE coupons (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code            VARCHAR(50) NOT NULL UNIQUE,
    discount_type   ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
    discount_value  DECIMAL(10,2) NOT NULL,
    min_order_amount DECIMAL(10,2) DEFAULT 0,
    max_uses        INT DEFAULT NULL,
    used_count      INT DEFAULT 0,
    expires_at      DATE DEFAULT NULL,
    status          ENUM('active','inactive') DEFAULT 'active',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: offers  (homepage promotional banners)
-- ---------------------------------------------------------------------
CREATE TABLE offers (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    image       VARCHAR(255) DEFAULT NULL,
    discount    VARCHAR(50) DEFAULT NULL,
    valid_until DATE DEFAULT NULL,
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: reservations
-- ---------------------------------------------------------------------
CREATE TABLE reservations (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED DEFAULT NULL,
    full_name       VARCHAR(120) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    phone           VARCHAR(20)  NOT NULL,
    guests          TINYINT UNSIGNED NOT NULL DEFAULT 2,
    occasion        VARCHAR(100) DEFAULT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    special_requests TEXT,
    status          ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_reservation_date (reservation_date)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: cart  (persistent server-side cart per user/session)
-- ---------------------------------------------------------------------
CREATE TABLE cart (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED DEFAULT NULL,
    session_id  VARCHAR(128) DEFAULT NULL,
    menu_id     INT UNSIGNED NOT NULL,
    quantity    INT UNSIGNED NOT NULL DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: orders
-- ---------------------------------------------------------------------
CREATE TABLE orders (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number    VARCHAR(30) NOT NULL UNIQUE,
    user_id         INT UNSIGNED DEFAULT NULL,
    full_name       VARCHAR(120) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    phone           VARCHAR(20)  NOT NULL,
    delivery_address VARCHAR(255) NOT NULL,
    coupon_id       INT UNSIGNED DEFAULT NULL,
    subtotal        DECIMAL(10,2) NOT NULL,
    discount        DECIMAL(10,2) DEFAULT 0,
    delivery_fee    DECIMAL(10,2) DEFAULT 0,
    total           DECIMAL(10,2) NOT NULL,
    payment_method  ENUM('cash','stripe','paypal') NOT NULL DEFAULT 'cash',
    payment_status  ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    order_status    ENUM('placed','confirmed','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'placed',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (coupon_id) REFERENCES coupons(id) ON DELETE SET NULL,
    INDEX idx_orders_status (order_status)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: order_items
-- ---------------------------------------------------------------------
CREATE TABLE order_items (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id    INT UNSIGNED NOT NULL,
    menu_id     INT UNSIGNED NOT NULL,
    item_name   VARCHAR(150) NOT NULL,   -- snapshot at time of order
    quantity    INT UNSIGNED NOT NULL DEFAULT 1,
    unit_price  DECIMAL(10,2) NOT NULL,
    line_total  DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: payments
-- ---------------------------------------------------------------------
CREATE TABLE payments (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id        INT UNSIGNED NOT NULL,
    transaction_id  VARCHAR(150) DEFAULT NULL,
    gateway         ENUM('cash','stripe','paypal') NOT NULL,
    amount          DECIMAL(10,2) NOT NULL,
    status          ENUM('pending','success','failed') DEFAULT 'pending',
    paid_at         DATETIME DEFAULT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: delivery_tracking
-- ---------------------------------------------------------------------
CREATE TABLE delivery_tracking (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id      INT UNSIGNED NOT NULL,
    status        ENUM('placed','confirmed','preparing','out_for_delivery','delivered','cancelled') NOT NULL,
    note          VARCHAR(255) DEFAULT NULL,
    updated_by    INT UNSIGNED DEFAULT NULL, -- admin id
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: newsletter
-- ---------------------------------------------------------------------
CREATE TABLE newsletter (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email       VARCHAR(150) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status      ENUM('subscribed','unsubscribed') DEFAULT 'subscribed'
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: contacts  (contact form submissions)
-- ---------------------------------------------------------------------
CREATE TABLE contacts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    phone       VARCHAR(20) DEFAULT NULL,
    subject     VARCHAR(200) DEFAULT NULL,
    message     TEXT NOT NULL,
    status      ENUM('new','read','replied') DEFAULT 'new',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: settings  (key-value site configuration, editable from admin)
-- ---------------------------------------------------------------------
CREATE TABLE settings (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key   VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TABLE: notifications  (admin panel alerts)
-- ---------------------------------------------------------------------
CREATE TABLE notifications (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150) NOT NULL,
    message     VARCHAR(255) NOT NULL,
    type        ENUM('order','reservation','contact','system') DEFAULT 'system',
    reference_id INT UNSIGNED DEFAULT NULL,
    is_read     TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- SAMPLE DATA
-- =====================================================================

-- Admin login: admin@ambala.com / Admin@123
-- IMPORTANT: change this password immediately after your first login in production.
INSERT INTO admins (name, email, password_hash, role) VALUES
('Julian Vane', 'admin@ambala.com', '$2b$12$5UmpjUSSNi16mKFtVdlI9.pDr5HuOX7kGcvjFIBCzYen68cpEnmDG', 'super_admin');

-- Categories
INSERT INTO categories (name, slug, icon, sort_order) VALUES
('Breakfast', 'breakfast', 'fa-mug-hot', 1),
('Lunch', 'lunch', 'fa-bowl-food', 2),
('Dinner', 'dinner', 'fa-utensils', 3),
('BBQ', 'bbq', 'fa-fire', 4),
('Chinese', 'chinese', 'fa-bowl-rice', 5),
('Fast Food', 'fast-food', 'fa-burger', 6),
('Biryani', 'biryani', 'fa-drumstick-bite', 7),
('Desserts', 'desserts', 'fa-ice-cream', 8),
('Drinks', 'drinks', 'fa-martini-glass', 9);

-- Menu items
INSERT INTO menu (category_id, name, slug, description, price, image, calories, prep_time, diet_type, spice_level, is_popular, is_new, is_special, rating) VALUES
(3, 'Truffle Risotto', 'truffle-risotto', 'Velvety slow-cooked Arborio rice folded with 24-month aged Reggiano and fresh truffle shavings.', 34.00, 'menu/truffle-risotto.jpg', 420, '25 mins', 'veg', 'mild', 1, 0, 1, 4.8),
(7, 'Ambala Biryani', 'ambala-biryani', 'Our 100-year-old family recipe. Dum-cooked lamb marinated in yogurt and 21 spices.', 28.00, 'menu/ambala-biryani.jpg', 610, '40 mins', 'non_veg', 'hot', 1, 0, 0, 5.0),
(4, 'Silk Road Kebabs', 'silk-road-kebabs', 'Finely ground beef skewers seasoned with aromatic sumac and fresh mint.', 24.00, 'menu/silk-road-kebabs.jpg', 480, '20 mins', 'non_veg', 'medium', 0, 1, 0, 4.7),
(3, 'A5 Wagyu Ribeye', 'a5-wagyu-ribeye', 'Sourced from Japan''s Kagoshima prefecture, butter-poached with aromatics and finished over open flame.', 64.00, 'menu/wagyu-ribeye.jpg', 780, '30 mins', 'non_veg', 'mild', 1, 0, 1, 5.0),
(3, 'Diver Scallops', 'diver-scallops', 'Hand-dived Atlantic scallops, cauliflower silk, and a reduction of pomegranate molasses.', 42.00, 'menu/diver-scallops.jpg', 340, '20 mins', 'non_veg', 'mild', 0, 0, 1, 4.6),
(1, 'Za\'atar Crusted Sea Bass', 'zaatar-sea-bass', 'Sustainable wild-caught sea bass, infused with hand-ground Middle Eastern herbs, over saffron cauliflower puree.', 38.00, 'menu/zaatar-sea-bass.jpg', 420, '25 mins', 'non_veg', 'medium', 1, 1, 1, 4.9);

-- Gallery
INSERT INTO gallery (title, image, category) VALUES
('Fine Dining Hall', 'gallery/dining-hall.jpg', 'interior'),
('Signature Cocktail', 'gallery/cocktail.jpg', 'drinks'),
('Chef at Work', 'gallery/chef-plating.jpg', 'kitchen'),
('Ambala Branding', 'gallery/branding.jpg', 'brand');

-- Testimonials
INSERT INTO testimonials (name, designation, message, rating) VALUES
('Alexander Vance', 'Culinary Critic, NY Times', 'The attention to detail at Ambala is unparalleled. Every dish tells a story of tradition meeting modernity.', 5);

-- Offers
INSERT INTO offers (title, description, discount, valid_until) VALUES
('Weekend Tasting Menu', 'Reserve the weekend chef''s tasting experience', '20% OFF', '2026-12-31');

-- Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Ambala Restaurant'),
('site_phone', '+1 (555) 000-0000'),
('site_email', 'reservations@ambala.com'),
('site_address', '123 Verdant Avenue, Suite 400, Gastronomy District, NY 10012'),
('opening_hours', 'Tues - Thurs: 5PM - 10PM | Fri - Sat: 5PM - 11PM | Sunday: 11AM - 9PM'),
('whatsapp_number', '15550000000'),
('instagram_url', 'https://instagram.com/ambalarestaurant'),
('facebook_url', 'https://facebook.com/ambalarestaurant'),
('google_map_embed', '');

-- Coupons
INSERT INTO coupons (code, discount_type, discount_value, min_order_amount, max_uses, expires_at) VALUES
('AMBALA10', 'percent', 10.00, 50.00, 100, '2026-12-31');
