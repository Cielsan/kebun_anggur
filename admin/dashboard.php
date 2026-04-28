<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$active_tab = $_GET['tab'] ?? 'dashboard';

// Stats
$total_customers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_price) FROM orders")->fetchColumn() ?: 0;
$pending_service = $pdo->query("SELECT COUNT(*) FROM service_bookings WHERE status = 'pending'")->fetchColumn();
$pending_training = $pdo->query("SELECT COUNT(*) FROM training_registrations WHERE status = 'pending'")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'waiting_approval'")->fetchColumn();

// Handle Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    $type = $_GET['type'] ?? 'order';

    if ($action === 'delete_product') {
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    } elseif ($action === 'delete_article') {
        $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$id]);
    } elseif ($action === 'delete_service') {
        $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
    } elseif ($action === 'delete_training') {
        $pdo->prepare("DELETE FROM training WHERE id = ?")->execute([$id]);
    } elseif ($action === 'approve' || $action === 'approve_order' || $action === 'complete_service' || $action === 'complete_training') {
        $target_type = ($action === 'complete_service') ? 'service' : (($action === 'complete_training') ? 'training' : $type);
        if ($target_type === 'order') {
            $pdo->prepare("UPDATE orders SET status = 'completed' WHERE id = ?")->execute([$id]);
        } elseif ($target_type === 'service') {
            $pdo->prepare("UPDATE service_bookings SET status = 'completed' WHERE id = ?")->execute([$id]);
        } elseif ($target_type === 'training') {
            $pdo->prepare("UPDATE training_registrations SET status = 'completed' WHERE id = ?")->execute([$id]);
        }
    } elseif ($action === 'cancel' || $action === 'cancel_order') {
        if ($type === 'order') {
            $pdo->beginTransaction();
            try {
                $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?")->execute([$id]);
                $items = $pdo->prepare("SELECT item_id, quantity FROM order_items WHERE order_id = ? AND item_type = 'product'");
                $items->execute([$id]);
                $product_items = $items->fetchAll();
                foreach ($product_items as $item) {
                    $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?")->execute([$item['quantity'], $item['item_id']]);
                }
                $pdo->commit();
            } catch (Exception $e) {
                $pdo->rollBack();
            }
        } elseif ($type === 'service') {
            $pdo->prepare("UPDATE service_bookings SET status = 'cancelled' WHERE id = ?")->execute([$id]);
        } elseif ($type === 'training') {
            $pdo->prepare("UPDATE training_registrations SET status = 'cancelled' WHERE id = ?")->execute([$id]);
        }
    }
    header("Location: dashboard.php?tab=" . $active_tab);
    exit;
}

// Handle add/update actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $category_id = $_POST['category_id'] ?? null;
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $benefits = $_POST['benefits'] ?? '';
        
        $image_url = '';
        
        // Handle file upload (max 2MB)
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $max_size = 2 * 1024 * 1024; // 2MB
            if ($_FILES['image']['size'] > $max_size) {
                die("Error: File terlalu besar! Maksimal 2MB.");
            }
            
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed_ext)) {
                die("Error: Format file tidak didukung! Gunakan JPG, PNG, atau GIF.");
            }
            
            $upload_dir = __DIR__ . '/../uploads/product_images/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $new_name = uniqid('img_', true) . '.' . $ext;
            $image_path = $upload_dir . $new_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                $image_url = '/uploads/product_images/' . $new_name;
            }
        }
        
        if ($name && $category_id) {
            $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, stock, image_url, benefits) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$category_id, $name, $description, $price, $stock, $image_url, $benefits]);
        }
        header("Location: dashboard.php?tab=products");
        exit;
    }
    if (isset($_POST['add_service'])) {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $duration = $_POST['duration'] ?? '';
        
        if ($name) {
            $stmt = $pdo->prepare("INSERT INTO services (name, description, price, duration) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $duration]);
        }
        header("Location: dashboard.php?tab=services");
        exit;
    }
    if (isset($_POST['add_training'])) {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $price = $_POST['price'] ?? 0;
        $bonus = $_POST['bonus'] ?? '';
        $max_participants = $_POST['max_participants'] ?? 20;
        
        if ($name) {
            $stmt = $pdo->prepare("INSERT INTO training (name, description, price, bonus, max_participants) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $bonus, $max_participants]);
        }
        header("Location: dashboard.php?tab=training");
        exit;
    }
    if (isset($_POST['add_article'])) {
        $category_id = $_POST['category_id'] ?? null;
        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        
        $image_url = '';
        
        // Handle file upload (max 2MB)
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $max_size = 2 * 1024 * 1024; // 2MB
            if ($_FILES['image']['size'] > $max_size) {
                die("Error: File terlalu besar! Maksimal 2MB.");
            }
            
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed_ext)) {
                die("Error: Format file tidak didukung! Gunakan JPG, PNG, atau GIF.");
            }
            
            $upload_dir = __DIR__ . '/../uploads/article_images/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $new_name = uniqid('art_', true) . '.' . $ext;
            $image_path = $upload_dir . $new_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
                $image_url = '/uploads/article_images/' . $new_name;
            }
        }
        
        if ($title && $category_id) {
            $stmt = $pdo->prepare("INSERT INTO articles (category_id, title, content, image_url) VALUES (?, ?, ?, ?)");
            $stmt->execute([$category_id, $title, $content, $image_url]);
        }
        header("Location: dashboard.php?tab=articles");
        exit;
    }
}

// Fetch data for tabs
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY type, name")->fetchAll();
$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
$training_list = $pdo->query("SELECT * FROM training ORDER BY id DESC")->fetchAll();
$articles = $pdo->query("SELECT a.*, c.name as category_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id ORDER BY a.id DESC")->fetchAll();
$orders = $pdo->query("SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 50")->fetchAll();
$service_bookings = $pdo->query("SELECT sb.*, u.username FROM service_bookings sb LEFT JOIN users u ON sb.user_id = u.id ORDER BY sb.created_at DESC LIMIT 50")->fetchAll();
$training_registrations = $pdo->query("SELECT tr.*, u.username FROM training_registrations tr LEFT JOIN users u ON tr.user_id = u.id ORDER BY tr.created_at DESC LIMIT 50")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kebun Anggur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex">
    <aside class="w-64 bg-green-800 text-white flex-shrink-0 hidden md:block">
        <div class="p-6">
            <h1 class="text-2xl font-bold flex items-center gap-2">
                <i class="fas fa-grapes"></i> Admin Panel
            </h1>
        </div>
        <nav class="mt-6">
            <a href="?tab=dashboard" class="block px-6 py-3 <?php echo $active_tab === 'dashboard' ? 'bg-green-900 border-l-4 border-white' : 'hover:bg-green-700'; ?> transition">Dashboard</a>
            <a href="?tab=products" class="block px-6 py-3 <?php echo $active_tab === 'products' ? 'bg-green-900 border-l-4 border-white' : 'hover:bg-green-700'; ?> transition">Produk</a>
            <a href="?tab=services" class="block px-6 py-3 <?php echo $active_tab === 'services' ? 'bg-green-900 border-l-4 border-white' : 'hover:bg-green-700'; ?> transition">Layanan</a>
            <a href="?tab=training" class="block px-6 py-3 <?php echo $active_tab === 'training' ? 'bg-green-900 border-l-4 border-white' : 'hover:bg-green-700'; ?> transition">Pelatihan</a>
            <a href="?tab=articles" class="block px-6 py-3 <?php echo $active_tab === 'articles' ? 'bg-green-900 border-l-4 border-white' : 'hover:bg-green-700'; ?> transition">Artikel</a>
            <a href="?tab=orders" class="block px-6 py-3 <?php echo $active_tab === 'orders' ? 'bg-green-900 border-l-4 border-white' : 'hover:bg-green-700'; ?> transition">Pesanan Produk <span class="bg-red-500 text-xs px-2 py-0.5 rounded-full ml-2"><?php echo $pending_orders; ?></span></a>
            <a href="?tab=service_bookings" class="block px-6 py-3 <?php echo $active_tab === 'service_bookings' ? 'bg-green-900 border-l-4 border-white' : 'hover:bg-green-700'; ?> transition">Pesanan Layanan <span class="bg-red-500 text-xs px-2 py-0.5 rounded-full ml-2"><?php echo $pending_service; ?></span></a>
            <a href="?tab=training_registrations" class="block px-6 py-3 <?php echo $active_tab === 'training_registrations' ? 'bg-green-900 border-l-4 border-white' : 'hover:bg-green-700'; ?> transition">Pendaftaran Pelatihan <span class="bg-red-500 text-xs px-2 py-0.5 rounded-full ml-2"><?php echo $pending_training; ?></span></a>
            <a href="../index.php" class="block px-6 py-3 hover:bg-green-700 transition mt-10">Lihat Toko</a>
            <a href="../logout.php" class="block px-6 py-3 hover:bg-red-700 transition">Logout</a>
        </nav>
    </aside>

    <main class="flex-grow p-8">
        <header class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800"><?php echo ucwords(str_replace('_', ' ', $active_tab)); ?></h2>
            <div class="flex items-center gap-4">
                <span class="text-gray-600">Admin</span>
                <div class="w-10 h-10 bg-green-200 rounded-full flex items-center justify-center text-green-700 font-bold">A</div>
            </div>
        </header>

        <?php if ($active_tab === 'dashboard'): ?>
        <!-- Dashboard Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-400 text-sm font-semibold uppercase">Total Customer</span>
                    <i class="fas fa-users text-blue-500"></i>
                </div>
                <p class="text-3xl font-bold"><?php echo $total_customers; ?></p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-400 text-sm font-semibold uppercase">Total Produk</span>
                    <i class="fas fa-box text-green-500"></i>
                </div>
                <p class="text-3xl font-bold"><?php echo $total_products; ?></p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-400 text-sm font-semibold uppercase">Total Pesanan</span>
                    <i class="fas fa-shopping-cart text-purple-500"></i>
                </div>
                <p class="text-3xl font-bold"><?php echo $total_orders; ?></p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-400 text-sm font-semibold uppercase">Pendapatan</span>
                    <i class="fas fa-money-bill-wave text-yellow-500"></i>
                </div>
                <p class="text-2xl font-bold text-green-700">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></p>
            </div>
        </div>

        <!-- Pending Items -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="font-bold text-gray-800 mb-4">Pesanan Layanan Pending</h3>
                <p class="text-3xl font-bold text-yellow-500"><?php echo $pending_service; ?></p>
                <a href="?tab=service_bookings" class="text-green-600 text-sm hover:underline">Lihat semua →</a>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="font-bold text-gray-800 mb-4">Pendaftaran Pelatihan Pending</h3>
                <p class="text-3xl font-bold text-yellow-500"><?php echo $pending_training; ?></p>
                <a href="?tab=training_registrations" class="text-green-600 text-sm hover:underline">Lihat semua →</a>
            </div>
        </div>

        <?php elseif ($active_tab === 'products'): ?>
        <!-- Products Management -->
        <div class="bg-white rounded-xl shadow-sm mb-6 overflow-hidden">
            <div class="p-6 border-b flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-800">Tambah Produk Baru</h3>
            </div>
            <form method="POST" enctype="multipart/form-data" class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="hidden" name="add_product" value="1">
                <select name="category_id" required class="px-4 py-2 border rounded-lg">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $c): if ($c['type'] === 'product'): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endif; endforeach; ?>
                </select>
                <input type="text" name="name" required placeholder="Nama Produk" class="px-4 py-2 border rounded-lg">
                <input type="number" name="price" required placeholder="Harga" class="px-4 py-2 border rounded-lg">
                <input type="number" name="stock" required placeholder="Stok" class="px-4 py-2 border rounded-lg">
                <input type="text" name="description" placeholder="Deskripsi" class="px-4 py-2 border rounded-lg">
                <div class="flex flex-col">
                    <label for="image" class="text-sm text-gray-600 mb-1">Gambar Produk (max 2MB)</label>
                    <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.gif" class="px-4 py-2 border rounded-lg">
                </div>
                <input type="text" name="benefits" placeholder="Keunggulan" class="px-4 py-2 border rounded-lg">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700">Simpan</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4">Gambar</th>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($products)): ?>
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada produk.</td></tr>
                    <?php else: foreach ($products as $p): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <?php if (!empty($p['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($p['image_url']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="w-16 h-16 object-cover rounded">
                            <?php else: ?>
                                <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center text-gray-400"><i class="fas fa-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($p['name']); ?></td>
                        <td class="px-6 py-4 text-gray-500"><?php echo htmlspecialchars($p['category_name']); ?></td>
                        <td class="px-6 py-4">Rp <?php echo number_format($p['price'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4"><?php echo $p['stock']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <a href="?action=delete_product&id=<?php echo $p['id']; ?>&tab=products" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($active_tab === 'services'): ?>
        <!-- Services Management -->
        <div class="bg-white rounded-xl shadow-sm mb-6 overflow-hidden">
            <div class="p-6 border-b bg-gray-50">
                <h3 class="font-bold text-gray-800">Tambah Layanan Baru</h3>
            </div>
            <form method="POST" class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="hidden" name="add_service" value="1">
                <input type="text" name="name" required placeholder="Nama Layanan" class="px-4 py-2 border rounded-lg">
                <input type="number" name="price" required placeholder="Harga" class="px-4 py-2 border rounded-lg">
                <input type="text" name="duration" placeholder="Durasi (contoh: 2-3 jam)" class="px-4 py-2 border rounded-lg">
                <input type="text" name="description" placeholder="Deskripsi" class="px-4 py-2 border rounded-lg lg:col-span-2">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700">Simpan</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4">Layanan</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Durasi</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($services)): ?>
                        <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada layanan.</td></tr>
                    <?php else: foreach ($services as $s): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($s['name']); ?></td>
                        <td class="px-6 py-4"><?php echo $s['price'] == 0 ? 'GRATIS' : 'Rp ' . number_format($s['price'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4 text-gray-500"><?php echo htmlspecialchars($s['duration']); ?></td>
                        <td class="px-6 py-4 text-center">
                            <a href="?action=delete_service&id=<?php echo $s['id']; ?>&tab=services" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($active_tab === 'training'): ?>
        <!-- Training Management -->
        <div class="bg-white rounded-xl shadow-sm mb-6 overflow-hidden">
            <div class="p-6 border-b bg-gray-50">
                <h3 class="font-bold text-gray-800">Tambah Program Pelatihan</h3>
            </div>
            <form method="POST" class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <input type="hidden" name="add_training" value="1">
                <input type="text" name="name" required placeholder="Nama Program" class="px-4 py-2 border rounded-lg">
                <input type="number" name="price" required placeholder="Harga per orang" class="px-4 py-2 border rounded-lg">
                <input type="number" name="max_participants" value="20" placeholder="Max Peserta" class="px-4 py-2 border rounded-lg">
                <input type="text" name="bonus" placeholder="Bonus (contoh: 1 Bibit Anggur)" class="px-4 py-2 border rounded-lg">
                <input type="text" name="description" placeholder="Deskripsi" class="px-4 py-2 border rounded-lg lg:col-span-2">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700">Simpan</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4">Program</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Bukti Bayar</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($training_list)): ?>
                        <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada program pelatihan.</td></tr>
                    <?php else: foreach ($training_list as $t): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($t['name']); ?></td>
                        <td class="px-6 py-4">Rp <?php echo number_format($t['price'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4 text-gray-500"><?php echo htmlspecialchars($t['bonus']); ?></td>
                        <td class="px-6 py-4 text-center">
                            <a href="?action=delete_training&id=<?php echo $t['id']; ?>&tab=training" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($active_tab === 'articles'): ?>
        <!-- Articles Management -->
        <div class="bg-white rounded-xl shadow-sm mb-6 overflow-hidden">
            <div class="p-6 border-b bg-gray-50">
                <h3 class="font-bold text-gray-800">Tambah Artikel Baru</h3>
            </div>
            <form method="POST" enctype="multipart/form-data" class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="hidden" name="add_article" value="1">
                <select name="category_id" required class="px-4 py-2 border rounded-lg">
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $c): if ($c['type'] === 'article'): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endif; endforeach; ?>
                </select>
                <input type="text" name="title" required placeholder="Judul Artikel" class="px-4 py-2 border rounded-lg">
                <div class="flex flex-col">
                    <label for="article_image" class="text-sm text-gray-600 mb-1">Gambar Artikel (max 2MB)</label>
                    <input type="file" name="image" id="article_image" accept=".jpg,.jpeg,.png,.gif" class="px-4 py-2 border rounded-lg">
                </div>
                <textarea name="content" placeholder="Konten Artikel" rows="3" class="px-4 py-2 border rounded-lg lg:col-span-2"></textarea>
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700">Simpan</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4">Judul</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($articles)): ?>
                        <tr><td colspan="3" class="px-6 py-8 text-center text-gray-500">Belum ada artikel.</td></tr>
                    <?php else: foreach ($articles as $a): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($a['title']); ?></td>
                        <td class="px-6 py-4 text-gray-500"><?php echo htmlspecialchars($a['category_name']); ?></td>
                        <td class="px-6 py-4 text-center">
                            <a href="?action=delete_article&id=<?php echo $a['id']; ?>&tab=articles" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($active_tab === 'orders'): ?>
        <!-- Orders List -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Metode & Total</th>
                        <th class="px-6 py-4">Bukti Bayar</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada pesanan produk.</td></tr>
                    <?php else: foreach ($orders as $o): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">#<?php echo $o['id']; ?></td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-800"><?php echo htmlspecialchars($o['username'] ?? 'User Dihapus'); ?></span><br>
                            <span class="text-xs text-gray-400"><?php echo date('d/m/y H:i', strtotime($o['created_at'])); ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs text-gray-500 block"><?php echo htmlspecialchars($o['payment_method'] ?? '-'); ?></span>
                            <span class="font-bold text-green-700">Rp <?php echo number_format($o['total_price'], 0, ',', '.'); ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($o['payment_proof']): ?>
                                <a href="../uploads/payment_proofs/<?php echo $o['payment_proof']; ?>" target="_blank" class="flex items-center gap-2 text-blue-600 hover:underline">
                                    <i class="fas fa-image"></i> Lihat Bukti
                                </a>
                            <?php else: ?>
                                <span class="text-gray-400 italic text-sm">Belum upload</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?php 
                                echo $o['status'] === 'completed' ? 'bg-green-100 text-green-700' : 
                                    ($o['status'] === 'waiting_approval' ? 'bg-blue-100 text-blue-700' : 
                                    ($o['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')); 
                            ?>">
                                <?php 
                                $status_labels = [
                                    'pending' => 'PENDING',
                                    'waiting_approval' => 'MENUNGGU APPROVAL',
                                    'completed' => 'SELESAI',
                                    'cancelled' => 'BATAL'
                                ];
                                echo $status_labels[$o['status']] ?? strtoupper($o['status']); 
                                ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <?php if ($o['status'] === 'waiting_approval'): ?>
                                    <a href="?action=approve&type=order&id=<?php echo $o['id']; ?>&tab=orders" class="bg-green-600 text-white p-2 rounded hover:bg-green-700" title="Setujui Pembayaran" onclick="return confirm('Setujui pesanan ini?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($o['status'] !== 'cancelled' && $o['status'] !== 'completed'): ?>
                                    <a href="?action=cancel&type=order&id=<?php echo $o['id']; ?>&tab=orders" class="bg-red-600 text-white p-2 rounded hover:bg-red-700" title="Batalkan" onclick="return confirm('Batalkan pesanan ini?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($active_tab === 'service_bookings'): ?>
        <!-- Service Bookings -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Kunjungan</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Bukti Bayar</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($service_bookings)): ?>
                        <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada pesanan layanan.</td></tr>
                    <?php else: foreach ($service_bookings as $sb): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><?php echo htmlspecialchars($sb['customer_name']); ?><br><span class="text-xs text-gray-500"><?php echo htmlspecialchars($sb['username'] ?? 'Guest'); ?></span></td>
                        <td class="px-6 py-4 text-sm"><?php echo htmlspecialchars($sb['address']); ?></td>
                        <td class="px-6 py-4"><?php echo date('d M Y', strtotime($sb['visit_date'])); ?></td>
                        <td class="px-6 py-4 text-center"><?php echo $sb['visit_count']; ?></td>
                        <td class="px-6 py-4 font-bold text-green-700">Rp <?php echo number_format($sb['total_price'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-bold text-gray-700 block"><?php echo htmlspecialchars($sb['payment_method'] ?? 'N/A'); ?></span>
                            <?php if ($sb['payment_proof']): ?>
                                <a href="../uploads/payment_proofs/<?php echo $sb['payment_proof']; ?>" target="_blank" class="text-green-600 text-xs hover:underline"><i class="fas fa-image"></i> Lihat Bukti</a>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?php 
                                echo $sb['status'] === 'completed' ? 'bg-green-100 text-green-700' : 
                                    ($sb['status'] === 'waiting_approval' ? 'bg-blue-100 text-blue-700' : 
                                    ($sb['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')); 
                            ?>">
                                <?php echo strtoupper($sb['status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <?php if ($sb['status'] === 'waiting_approval'): ?>
                                    <a href="?action=approve&type=service&id=<?php echo $sb['id']; ?>&tab=service_bookings" class="bg-green-600 text-white p-2 rounded hover:bg-green-700" title="Setujui" onclick="return confirm('Setujui pesanan ini?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($sb['status'] !== 'cancelled' && $sb['status'] !== 'completed'): ?>
                                    <a href="?action=cancel&type=service&id=<?php echo $sb['id']; ?>&tab=service_bookings" class="bg-red-600 text-white p-2 rounded hover:bg-red-700" title="Batalkan" onclick="return confirm('Batalkan pesanan ini?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="?action=delete_service&id=<?php echo $sb['id']; ?>&tab=service_bookings" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <?php elseif ($active_tab === 'training_registrations'): ?>
        <!-- Training Registrations -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Telepon</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Peserta</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Bukti Bayar</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (empty($training_registrations)): ?>
                        <tr><td colspan="9" class="px-6 py-8 text-center text-gray-500">Belum ada pendaftaran pelatihan.</td></tr>
                    <?php else: foreach ($training_registrations as $tr): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><?php echo htmlspecialchars($tr['participant_name']); ?><br><span class="text-xs text-gray-500"><?php echo htmlspecialchars($tr['username'] ?? 'Guest'); ?></span></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($tr['phone']); ?></td>
                        <td class="px-6 py-4"><?php echo date('d M Y', strtotime($tr['training_date'])); ?></td>
                        <td class="px-6 py-4 text-center"><?php echo $tr['participant_count']; ?></td>
                        <td class="px-6 py-4 font-bold text-green-700">Rp <?php echo number_format($tr['total_price'], 0, ',', '.'); ?></td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-bold text-gray-700 block"><?php echo htmlspecialchars($tr['payment_method'] ?? 'N/A'); ?></span>
                            <?php if ($tr['payment_proof']): ?>
                                <a href="../uploads/payment_proofs/<?php echo $tr['payment_proof']; ?>" target="_blank" class="text-green-600 text-xs hover:underline"><i class="fas fa-image"></i> Lihat Bukti</a>
                            <?php endif; ?>
                            <br><span class="text-[10px] text-gray-400 italic">Bonus: <?php echo htmlspecialchars($tr['bonus_item']); ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?php 
                                echo $tr['status'] === 'completed' ? 'bg-green-100 text-green-700' : 
                                    ($tr['status'] === 'waiting_approval' ? 'bg-blue-100 text-blue-700' : 
                                    ($tr['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')); 
                            ?>">
                                <?php echo strtoupper($tr['status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <?php if ($tr['status'] === 'waiting_approval'): ?>
                                    <a href="?action=approve&type=training&id=<?php echo $tr['id']; ?>&tab=training_registrations" class="bg-green-600 text-white p-2 rounded hover:bg-green-700" title="Setujui" onclick="return confirm('Setujui pesanan ini?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($tr['status'] !== 'cancelled' && $tr['status'] !== 'completed'): ?>
                                    <a href="?action=cancel&type=training&id=<?php echo $tr['id']; ?>&tab=training_registrations" class="bg-red-600 text-white p-2 rounded hover:bg-red-700" title="Batalkan" onclick="return confirm('Batalkan pesanan ini?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="?action=delete_training&id=<?php echo $tr['id']; ?>&tab=training_registrations" class="text-red-500 hover:text-red-700" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>
