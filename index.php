<?php
require_once 'includes/db.php';
include 'includes/header.php';

$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT 6")->fetchAll();
$services = $pdo->query("SELECT * FROM services ORDER BY id LIMIT 2")->fetchAll();
$training = $pdo->query("SELECT * FROM training ORDER BY id LIMIT 2")->fetchAll();
$articles = $pdo->query("SELECT a.*, c.name as category_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id ORDER BY a.id DESC LIMIT 3")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 3")->fetchAll();
?>
<!-- Banner Utama -->
<section class="bg-gradient-to-br from-green-700 to-green-900 text-white py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-10 left-10 w-32 h-32 border-4 border-white rounded-full"></div>
        <div class="absolute bottom-20 right-20 w-48 h-48 border-4 border-white rounded-full"></div>
    </div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">Nikmati Kesegaran<br>Langsung dari Kebun</h1>
        <p class="text-xl md:text-2xl mb-10 text-green-100 max-w-3xl mx-auto">Budidaya anggur berkualitas tinggi dengan perawatan profesional untuk hasil panen yang memuaskan.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="produk.php" class="bg-white text-green-700 px-8 py-4 rounded-full font-bold text-lg hover:bg-green-50 transition shadow-lg">
                <i class="fas fa-shopping-bag mr-2"></i> Belanja Sekarang
            </a>
            <a href="pelatihan.php" class="border-2 border-white text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-green-700 transition">
                <i class="fas fa-graduation-cap mr-2"></i> Ikut Pelatihan
            </a>
        </div>
    </div>
</section>

<!-- Keunggulan -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div class="p-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-seedling text-green-700 text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Bibit Unggul</h3>
                <p class="text-gray-600 text-sm">Bibit anggur import berkualitas tinggi</p>
            </div>
            <div class="p-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tools text-green-700 text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Perawatan Profesional</h3>
                <p class="text-gray-600 text-sm">Tim ahli dengan pengalaman bertahun-tahun</p>
            </div>
            <div class="p-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-truck text-green-700 text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Pengiriman Aman</h3>
                <p class="text-gray-600 text-sm">Packing ketat untuk keamanan tanaman</p>
            </div>
            <div class="p-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-green-700 text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Konsultasi Gratis</h3>
                <p class="text-gray-600 text-sm">Tim kami siap membantu kapan saja</p>
            </div>
        </div>
    </div>
</section>

<!-- Produk Unggulan -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Produk Unggulan Kami</h2>
            <p class="text-gray-600">Pilihan terbaik untuk memulai kebun anggur Anda</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($products as $p): ?>
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow border border-gray-100">
                <div class="relative">
                    <img src="<?php echo htmlspecialchars($p['image_url']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="w-full h-48 object-cover">
                    <span class="absolute top-3 left-3 bg-green-600 text-white text-xs px-3 py-1 rounded-full"><?php echo htmlspecialchars($p['category_name']); ?></span>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2 text-gray-800"><?php echo htmlspecialchars($p['name']); ?></h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2"><?php echo htmlspecialchars($p['description']); ?></p>
                    <?php if ($p['benefits']): ?>
                    <p class="text-green-600 text-xs mb-3"><i class="fas fa-check-circle mr-1"></i> <?php echo htmlspecialchars($p['benefits']); ?></p>
                    <?php endif; ?>
                    <div class="flex justify-between items-center mt-4">
                        <div>
                            <span class="text-green-700 font-bold text-lg">Rp <?php echo number_format($p['price'], 0, ',', '.'); ?></span>
                            <span class="text-gray-400 text-xs ml-2">Stok: <?php echo $p['stock']; ?></span>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="add_to_cart.php?product_id=<?php echo $p['id']; ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                                <i class="fas fa-cart-plus"></i>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm">Login untuk Beli</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-10">
            <a href="produk.php" class="inline-block bg-green-700 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-800 transition shadow-lg">
                Lihat Semua Produk <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Layanan Perawatan -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Layanan Perawatan Anggur</h2>
            <p class="text-gray-600">Tim ahli kami siap merawat tanaman anggur Anda</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <?php foreach ($services as $s): ?>
            <div class="bg-gray-50 p-8 rounded-xl border-l-4 border-green-600">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($s['name']); ?></h3>
                        <p class="text-gray-600 text-sm mt-1"><?php echo htmlspecialchars($s['description']); ?></p>
                    </div>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold whitespace-nowrap">
                        <?php echo $s['price'] == 0 ? 'GRATIS' : 'Rp ' . number_format($s['price'], 0, ',', '.'); ?>
                    </span>
                </div>
                <div class="flex items-center text-gray-500 text-sm mb-4">
                    <i class="fas fa-clock mr-2"></i> <?php echo htmlspecialchars($s['duration']); ?>
                </div>
                <a href="layanan.php" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition">
                    Pesan Sekarang
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Pelatihan -->
<section class="py-16 bg-green-700 text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-3">Program Pelatihan Budidaya Anggur</h2>
            <p class="text-green-100">Tingkatkan skill dan pengetahuan Anda bersama ahli anggur</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <?php foreach ($training as $t): ?>
            <div class="bg-white/10 backdrop-blur p-8 rounded-xl">
                <h3 class="text-xl font-bold mb-3"><?php echo htmlspecialchars($t['name']); ?></h3>
                <p class="text-green-100 text-sm mb-4"><?php echo htmlspecialchars($t['description']); ?></p>
                <div class="flex flex-wrap gap-4 mb-4">
                    <span class="bg-white/20 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-tag mr-1"></i> Rp <?php echo number_format($t['price'], 0, ',', '.'); ?> / orang
                    </span>
                    <span class="bg-yellow-500/30 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-gift mr-1"></i> Bonus: <?php echo htmlspecialchars($t['bonus']); ?>
                    </span>
                </div>
                <a href="pelatihan.php" class="inline-block bg-white text-green-700 px-6 py-2 rounded-lg font-bold hover:bg-green-50 transition">
                    Daftar Sekarang
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Artikel Terbaru -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Artikel Terbaru</h2>
            <p class="text-gray-600">Tips dan panduan seputar budidaya anggur</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($articles as $a): ?>
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                <img src="<?php echo htmlspecialchars($a['image_url']); ?>" alt="" class="w-full h-40 object-cover">
                <div class="p-6">
                    <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full"><?php echo htmlspecialchars($a['category_name']); ?></span>
                    <h3 class="text-lg font-bold text-gray-800 mt-3 mb-2 line-clamp-2"><?php echo htmlspecialchars($a['title']); ?></h3>
                    <p class="text-gray-600 text-sm line-clamp-3 mb-4"><?php echo htmlspecialchars($a['content']); ?></p>
                    <a href="artikel.php?id=<?php echo $a['id']; ?>" class="text-green-700 font-semibold text-sm hover:underline">
                        Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-10">
            <a href="artikel.php" class="inline-block bg-green-700 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-800 transition">
                Lihat Semua Artikel <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Testimoni -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-3">Testimoni Pelanggan</h2>
            <p class="text-gray-600">Apa kata mereka yang sudah bergabung dengan kami</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($testimonials as $t): ?>
            <div class="bg-gray-50 p-8 rounded-xl relative">
                <div class="absolute -top-4 left-8">
                    <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white text-xl">
                        <i class="fas fa-quote-left"></i>
                    </div>
                </div>
                <div class="flex mb-3 mt-2">
                    <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                        <i class="fas fa-star text-yellow-400"></i>
                    <?php endfor; ?>
                </div>
                <p class="text-gray-700 mb-6 italic">"<?php echo htmlspecialchars($t['content']); ?>"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-200 rounded-full flex items-center justify-center text-green-700 font-bold">
                        <?php echo strtoupper(substr($t['customer_name'], 0, 1)); ?>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800"><?php echo htmlspecialchars($t['customer_name']); ?></p>
                        <p class="text-gray-500 text-xs">Pelanggan</p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-green-600 to-green-800 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Siap Memulai Kebun Anggur Anda?</h2>
        <p class="text-green-100 mb-8 max-w-2xl mx-auto">Hubungi kami sekarang untuk konsultasi gratis dan temukan solusi terbaik untuk kebutuhan anggur Anda.</p>
        <a href="kontak.php" class="bg-white text-green-700 px-10 py-4 rounded-full font-bold text-lg hover:bg-green-50 transition shadow-lg inline-flex items-center gap-2">
            <i class="fab fa-whatsapp text-2xl"></i> Hubungi Kami
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
