<?php
require_once 'includes/db.php';
include 'includes/header.php';

$category_slug = $_GET['category'] ?? null;
$product_id = $_GET['id'] ?? null;
$categories = $pdo->query("SELECT * FROM categories WHERE type = 'product' ORDER BY name")->fetchAll();

if ($category_slug) {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE c.slug = ? ORDER BY p.id DESC");
    $stmt->execute([$category_slug]);
} else {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
}
$products = $stmt->fetchAll();

$current_category = null;
if ($category_slug) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$category_slug]);
    $current_category = $stmt->fetch();
}

if ($product_id) {
    $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $images = $stmt->fetchAll();
}
?>
<div class="container mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar Categories -->
        <aside class="w-full md:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-md p-6 sticky top-24">
                <h3 class="font-bold text-lg mb-4 text-gray-800">Kategori Produk</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="produk.php" class="block px-4 py-2 rounded-lg <?php echo !$category_slug ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-gray-100'; ?> transition">
                            Semua Produk
                        </a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                    <li>
                        <a href="produk.php?category=<?php echo $cat['slug']; ?>" class="block px-4 py-2 rounded-lg <?php echo $category_slug === $cat['slug'] ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-gray-100'; ?> transition">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <!-- Product Grid -->
        <main class="flex-grow">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <?php echo $current_category ? htmlspecialchars($current_category['name']) : 'Semua Produk'; ?>
                </h1>
                <p class="text-gray-600"><?php echo count($products); ?> produk ditemukan</p>
            </div>

            <!-- Tampilkan gambar produk -->
            <div class="product-images">
                <?php if (!empty($images)): ?>
                    <?php foreach ($images as $image): ?>
                        <img src="<?php echo htmlspecialchars($image['image_url']); ?>" alt="Gambar Produk">
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if (empty($products)): ?>
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <i class="fas fa-box-open text-6xl text-gray-200 mb-4"></i>
                    <p class="text-gray-500 text-lg">Tidak ada produk dalam kategori ini.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($products as $p): ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all border border-gray-100 group">
                        <div class="relative">
                            <img src="<?php echo htmlspecialchars($p['image_url']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="w-full h-48 object-cover group-hover:scale-105 transition-transform">
                            <span class="absolute top-3 left-3 bg-green-600 text-white text-xs px-3 py-1 rounded-full">
                                <?php echo htmlspecialchars($p['category_name']); ?>
                            </span>
                            <?php if ($p['stock'] <= 5 && $p['stock'] > 0): ?>
                                <span class="absolute top-3 right-3 bg-orange-500 text-white text-xs px-3 py-1 rounded-full">Stok Terbatas</span>
                            <?php elseif ($p['stock'] == 0): ?>
                                <span class="absolute top-3 right-3 bg-red-500 text-white text-xs px-3 py-1 rounded-full">Habis</span>
                            <?php endif; ?>
                        </div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($p['name']); ?></h3>
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2"><?php echo htmlspecialchars($p['description']); ?></p>
                            <?php if ($p['benefits']): ?>
                            <p class="text-green-600 text-xs mb-3"><i class="fas fa-check-circle mr-1"></i> <?php echo htmlspecialchars($p['benefits']); ?></p>
                            <?php endif; ?>
                            <div class="flex justify-between items-center pt-4 border-t">
                                <div>
                                    <span class="text-green-700 font-bold text-xl">Rp <?php echo number_format($p['price'], 0, ',', '.'); ?></span>
                                    <p class="text-gray-400 text-xs">Stok: <?php echo $p['stock']; ?></p>
                                </div>
                                <?php if (isset($_SESSION['user_id']) && $p['stock'] > 0): ?>
                                    <a href="add_to_cart.php?product_id=<?php echo $p['id']; ?>" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                                        <i class="fas fa-cart-plus"></i> <span class="hidden sm:inline">Keranjang</span>
                                    </a>
                                <?php elseif ($p['stock'] == 0): ?>
                                    <span class="text-gray-400 text-sm">Stok Habis</span>
                                <?php else: ?>
                                    <a href="login.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm">Login untuk Beli</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
