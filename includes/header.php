<?php
require_once 'includes/db.php';

$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetchColumn();
}

$product_categories = [];
$stmt = $pdo->prepare("SELECT * FROM categories WHERE type = 'product' ORDER BY name");
$stmt->execute();
$product_categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebun Anggur - Segar & Manis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        .dropdown:hover .dropdown-menu { display: block; }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <nav class="bg-green-700 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold flex items-center gap-2">
                    <i class="fas fa-grapes"></i>
                    Kebun Anggur
                </a>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="index.php" class="hover:text-green-200 transition font-medium">Beranda</a>
                    <div class="dropdown relative">
                        <a href="produk.php" class="hover:text-green-200 transition font-medium flex items-center gap-1 cursor-pointer">
                            Produk <i class="fas fa-chevron-down text-xs"></i>
                        </a>
                        <div class="dropdown-menu absolute left-0 mt-2 w-56 bg-white text-gray-800 rounded-lg shadow-xl py-2 hidden z-50">
                            <?php foreach ($product_categories as $cat): ?>
                                <a href="produk.php?category=<?php echo $cat['slug']; ?>" class="block px-4 py-2 hover:bg-green-50 transition">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <a href="artikel.php" class="hover:text-green-200 transition font-medium">Artikel</a>
                    <a href="layanan.php" class="hover:text-green-200 transition font-medium">Layanan Perawatan</a>
                    <a href="pelatihan.php" class="hover:text-green-200 transition font-medium">Pelatihan</a>
                    <a href="tentang.php" class="hover:text-green-200 transition font-medium">Tentang Kami</a>
                    <a href="kontak.php" class="hover:text-green-200 transition font-medium">Kontak</a>
                </div>
                <div class="flex items-center gap-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="cart.php" class="relative hover:text-green-200 transition" title="Keranjang Belanja">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <?php if ($cart_count > 0): ?>
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="admin/dashboard.php" class="bg-green-600 px-3 py-1 rounded hover:bg-green-500 transition text-sm">Admin</a>
                        <?php else: ?>
                            <a href="customer/dashboard.php" class="hover:text-green-200 transition text-sm">Pesanan Saya</a>
                        <?php endif; ?>
                        <span class="text-green-200">|</span>
                        <span class="font-semibold text-sm"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="logout.php" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded transition text-sm">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="hover:text-green-200 transition text-sm">Login</a>
                        <a href="register.php" class="bg-white text-green-700 px-4 py-1 rounded font-semibold hover:bg-green-50 transition">Daftar</a>
                    <?php endif; ?>
                    <button id="mobile-menu-btn" class="md:hidden text-xl">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
            <div id="mobile-menu" class="md:hidden hidden mt-4 pb-4 space-y-3">
                <a href="index.php" class="block hover:text-green-200 transition">Beranda</a>
                <div class="relative">
                    <a href="produk.php" class="block hover:text-green-200 transition">Produk <i class="fas fa-chevron-down text-xs"></i></a>
                    <div class="pl-4 mt-2 space-y-2">
                        <?php foreach ($product_categories as $cat): ?>
                            <a href="produk.php?category=<?php echo $cat['slug']; ?>" class="block hover:text-green-200 transition text-sm"><?php echo htmlspecialchars($cat['name']); ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="artikel.php" class="block hover:text-green-200 transition">Artikel</a>
                <a href="layanan.php" class="block hover:text-green-200 transition">Layanan Perawatan</a>
                <a href="pelatihan.php" class="block hover:text-green-200 transition">Pelatihan</a>
                <a href="tentang.php" class="block hover:text-green-200 transition">Tentang Kami</a>
                <a href="kontak.php" class="block hover:text-green-200 transition">Kontak</a>
            </div>
        </div>
    </nav>
    <main class="flex-grow">
    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
