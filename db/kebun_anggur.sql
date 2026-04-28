-- Database dump untuk PhpMyAdmin - Kebun Anggur
-- Export: Buka PhpMyAdmin -> Pilih database -> Import -> Upload file ini

CREATE DATABASE IF NOT EXISTS kebun_anggur CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE kebun_anggur;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: categories
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    type ENUM('product', 'article') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: products
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    image_url TEXT,
    benefits TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table: product_images
CREATE TABLE IF NOT EXISTS product_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image_url TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table: articles
CREATE TABLE IF NOT EXISTS articles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    image_url TEXT,
    author VARCHAR(100) DEFAULT 'Admin',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table: services
CREATE TABLE IF NOT EXISTS services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    duration VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: training
CREATE TABLE IF NOT EXISTS training (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    bonus TEXT,
    max_participants INT DEFAULT 20,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: trainings
CREATE TABLE IF NOT EXISTS trainings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    date DATE NOT NULL,
    location VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table: orders
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'waiting_approval', 'completed', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(100),
    payment_proof TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table: order_items
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    item_id INT NOT NULL,
    item_type ENUM('product', 'service') NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table: cart
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table: service_bookings
CREATE TABLE IF NOT EXISTS service_bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    customer_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    visit_date DATE NOT NULL,
    visit_count INT DEFAULT 1,
    notes TEXT,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table: training_registrations
CREATE TABLE IF NOT EXISTS training_registrations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    participant_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    participant_count INT DEFAULT 1,
    training_date DATE NOT NULL,
    notes TEXT,
    total_price DECIMAL(10, 2) NOT NULL,
    bonus_item TEXT,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table: testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    rating INT DEFAULT 5,
    image_url TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default admin (password: admin123)
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert categories
INSERT INTO categories (name, slug, type) VALUES
('Bibit Anggur Import', 'bibit-anggur-import', 'product'),
('Tanaman Buah dalam Pot', 'tanaman-buah-dalam-pot', 'product'),
('Media Tanam', 'media-tanam', 'product'),
('Pupuk Anggur', 'pupuk-anggur', 'product'),
('Cara Menanam Anggur', 'cara-menanam-anggur', 'article'),
('Perawatan Anggur', 'perawatan-anggur', 'article'),
('Pembuahan Anggur', 'pembuahan-anggur', 'article');

-- Insert sample products
INSERT INTO products (category_id, name, description, price, stock, image_url, benefits) VALUES
(1, 'Bibit Anggur Jupiter', 'Bibit anggur import terbaik, genjah dan manis. Cocok untuk iklim Indonesia.', 75000.00, 50, 'https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?q=80&w=400', 'Buah manis, tanpa biji, produksi tinggi'),
(1, 'Bibit Anggur Melbourne', 'Bibit anggur import dari Australia. Tahan penyakit dan mudah dirawat.', 85000.00, 30, 'https://images.unsplash.com/photo-1567306699563-60c5e3c3f5e1?q=80&w=400', 'Rasa manis legit, tekstur renyah'),
(2, 'Anggur dalam Pot Mini', 'Tanaman anggur dalam pot siap buah. Perawatan mudah.', 125000.00, 15, 'https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?q=80&w=400', 'Siap buah dalam 6 bulan'),
(3, 'Paket Media Tanam Anggur', 'Campuran tanah, sekam, dan pupuk lengkap untuk anggur.', 45000.00, 100, 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?q=80&w=400', 'Formula khusus anggur');

-- Insert sample services
INSERT INTO services (name, description, price, duration) VALUES
('Layanan Perawatan Anggur', 'Kunjungan langsung ke lokasi untuk perawatan tanaman anggur Anda.', 250000.00, '2-3 jam'),
('Konsultasi Taman Anggur', 'Konsultasi gratis melalui WhatsApp atau kunjungan ringan.', 0.00, '30 menit');
