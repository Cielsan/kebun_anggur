<?php
// setup_db.php - Setup database untuk Kebun Anggur
require_once 'includes/db.php';

$queries = [
    "CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT NOT NULL CHECK(role IN ('admin', 'customer')),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        slug TEXT UNIQUE NOT NULL,
        type TEXT NOT NULL CHECK(type IN ('product', 'article')),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        category_id INTEGER,
        name TEXT NOT NULL,
        description TEXT,
        price REAL NOT NULL,
        stock INTEGER DEFAULT 0,
        image_url TEXT,
        benefits TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id)
    )",
    "CREATE TABLE IF NOT EXISTS articles (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        category_id INTEGER,
        title TEXT NOT NULL,
        content TEXT,
        image_url TEXT,
        author TEXT DEFAULT 'Admin',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id)
    )",
    "CREATE TABLE IF NOT EXISTS services (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        price REAL NOT NULL,
        duration TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS training (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        price REAL NOT NULL,
        bonus TEXT,
        max_participants INTEGER DEFAULT 20,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS service_bookings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        customer_name TEXT NOT NULL,
        phone TEXT NOT NULL,
        address TEXT NOT NULL,
        visit_date DATE NOT NULL,
        visit_count INTEGER DEFAULT 1,
        notes TEXT,
        total_price REAL NOT NULL,
        status TEXT DEFAULT 'pending',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS training_registrations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        participant_name TEXT NOT NULL,
        phone TEXT NOT NULL,
        participant_count INTEGER DEFAULT 1,
        training_date DATE NOT NULL,
        notes TEXT,
        total_price REAL NOT NULL,
        bonus_item TEXT,
        status TEXT DEFAULT 'pending',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        total_price REAL NOT NULL,
        status TEXT DEFAULT 'pending',
        payment_method TEXT,
        payment_proof TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",
    "CREATE TABLE IF NOT EXISTS order_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER NOT NULL,
        item_id INTEGER NOT NULL,
        item_type TEXT NOT NULL CHECK(item_type IN ('product', 'service')),
        quantity INTEGER NOT NULL,
        price REAL NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id)
    )",
    "CREATE TABLE IF NOT EXISTS cart (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        quantity INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (product_id) REFERENCES products(id)
    )",
    "CREATE TABLE IF NOT EXISTS testimonials (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        customer_name TEXT NOT NULL,
        content TEXT NOT NULL,
        rating INTEGER DEFAULT 5,
        image_url TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($queries as $query) {
    $pdo->exec($query);
}

// Insert categories
$categories = [
    ['Bibit Anggur Import', 'bibit-anggur-import', 'product'],
    ['Tanaman Buah dalam Pot', 'tanaman-buah-dalam-pot', 'product'],
    ['Media Tanam', 'media-tanam', 'product'],
    ['Pupuk Anggur', 'pupuk-anggur', 'product'],
    ['Cara Menanam Anggur', 'cara-menanam-anggur', 'article'],
    ['Perawatan Anggur', 'perawatan-anggur', 'article'],
    ['Pembuahan Anggur', 'pembuahan-anggur', 'article'],
    ['Dokumentasi Panen', 'dokumentasi-panen', 'article'],
    ['Dokumentasi Pelatihan', 'dokumentasi-pelatihan', 'article'],
    ['Dokumentasi Layanan', 'dokumentasi-layanan', 'article']
];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM categories");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, type) VALUES (?, ?, ?)");
    foreach ($categories as $c) {
        $stmt->execute($c);
    }
}

// Insert products if empty
$stmt = $pdo->prepare("SELECT COUNT(*) FROM products");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $products = [
        [1, 'Bibit Anggur Jupiter', 'Bibit anggur import terbaik, genjah dan manis. Cocok untuk iklim Indonesia.', 75000, 50, 'https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?q=80&w=400', 'Buah manis, tanpa biji, produksi tinggi'],
        [1, 'Bibit Anggur Melbourne', 'Bibit anggur import dari Australia. Tahan penyakit dan mudah dirawat.', 85000, 30, 'https://images.unsplash.com/photo-1567306699563-60c5e3c3f5e1?q=80&w=400', 'Rasa manis legit, tekstur renyah'],
        [1, 'Bibit Anggur Juliet', 'Bibit anggur ungu import. Cocok untuk vineyard rumahan.', 90000, 25, 'https://images.unsplash.com/photo-1537640538966-79f369143f8f?q=80&w=400', 'Warna ungu menarik, kaya antioksidan'],
        [2, 'Anggur dalam Pot Mini', 'Tanaman anggur dalam pot siap buah. Perawatan mudah.', 125000, 15, 'https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?q=80&w=400', 'Siap buah dalam 6 bulan'],
        [3, 'Paket Media Tanam Anggur', 'Campuran tanah, sekam, dan pupuk lengkap untuk anggur.', 45000, 100, 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?q=80&w=400', 'Formula khusus anggur'],
        [4, 'Pupuk Organik Anggur', 'Pupuk khusus anggur untuk pertumbuhan dan pembuahan optimal.', 35000, 80, 'https://images.unsplash.com/photo-1471194402529-8e0f5a675de6?q=80&w=400', '100% organik, aman untuk tanaman']
    ];
    $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, stock, image_url, benefits) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $p) {
        $stmt->execute($p);
    }
}

// Insert services if empty
$stmt = $pdo->prepare("SELECT COUNT(*) FROM services");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $services = [
        ['Layanan Perawatan Anggur', 'Kunjungan langsung ke lokasi untuk perawatan tanaman anggur Anda. Dilakukan oleh tenaga ahli.', 250000, '2-3 jam per kunjungan'],
        ['Konsultasi Taman Anggur', 'Konsultasi gratis melalui WhatsApp atau kunjungan ringan untuk evaluasi taman anggur Anda.', 0, '30 menit']
    ];
    $stmt = $pdo->prepare("INSERT INTO services (name, description, price, duration) VALUES (?, ?, ?, ?)");
    foreach ($services as $s) {
        $stmt->execute($s);
    }
}

// Insert training if empty
$stmt = $pdo->prepare("SELECT COUNT(*) FROM training");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $training = [
        ['Pelatihan Budidaya Anggur Dasar', 'Pelatihan dasar budidaya anggur untuk pemula. Materi meliputi: pemilihanbibit, penanaman, perawatan harian, dan penanganan hama.', 250000, '1 Bibit Anggur Jupiter', 20],
        ['Pelatihan Lanjutan', 'Pelatihan lanjutan untuk yang sudah mengikuti pelatihan dasar. Fokus pada teknik pemangkasan, okulasi, dan optimasi pembuahan.', 350000, '1 Bibit Anggur Premium', 15]
    ];
    $stmt = $pdo->prepare("INSERT INTO training (name, description, price, bonus, max_participants) VALUES (?, ?, ?, ?, ?)");
    foreach ($training as $t) {
        $stmt->execute($t);
    }
}

// Insert articles if empty
$stmt = $pdo->prepare("SELECT COUNT(*) FROM articles");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $articles = [
        [5, 'Cara Menanam Anggur di Pot untuk Pemula', 'Menanam anggur di pot sangat cocok untuk yang memiliki lahan terbatas. Berikut langkah-langkahnya...', 'https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?q=80&w=400'],
        [6, 'Tips Perawatan Anggur Agar Buahnya Manis', 'Kunci mendapatkan buah anggur yang manis adalah perawatan yang konsisten. Berikut tips dari kami...', 'https://images.unsplash.com/photo-1537640538966-79f369143f8f?q=80&w=400'],
        [7, 'Masa Pembuahan Anggur: Yang Perlu Anda Ketahui', 'Memahami masa pembuahan sangat penting untuk mendapatkan hasil panen yang optimal...', 'https://images.unsplash.com/photo-1596333522248-1018528d02e3?q=80&w=400']
    ];
    $stmt = $pdo->prepare("INSERT INTO articles (category_id, title, content, image_url) VALUES (?, ?, ?, ?)");
    foreach ($articles as $a) {
        $stmt->execute($a);
    }
}

// Insert testimonials if empty
$stmt = $pdo->prepare("SELECT COUNT(*) FROM testimonials");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $testimonials = [
        ['Budi Santoso', 'Pelayanan sangat memuaskan! Anggur yang saya beli berkualitas tinggi dan tumbuh dengan baik di halaman rumah.', 5],
        ['Siti Rahayu', 'Pelatihan yang diberikan sangat informatif. Saya jadi paham cara merawat anggur dengan benar.', 5],
        ['Ahmad Fauzi', 'Sudah 3 kali merawat anggur dengan layanan mereka dan hasilnya selalu memuaskan. Highly recommended!', 5]
    ];
    $stmt = $pdo->prepare("INSERT INTO testimonials (customer_name, content, rating) VALUES (?, ?, ?)");
    foreach ($testimonials as $t) {
        $stmt->execute($t);
    }
}

// Add default admin if not exists
$admin_username = 'admin';
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
$stmt->execute([$admin_username]);
if ($stmt->fetchColumn() == 0) {
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $stmt->execute([$admin_username, $admin_password]);
    echo "Default admin created: admin / admin123\n";
}

echo "Database setup completed successfully!";
?>
