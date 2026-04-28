<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = false;

if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cart_id, $_SESSION['user_id']]);
    header("Location: cart.php");
    exit;
}

if (isset($_GET['update'])) {
    $cart_id = intval($_GET['update']);
    $qty = max(1, intval($_GET['qty'] ?? 1));
    
    // Check stock before updating
    $stmt = $pdo->prepare("
        SELECT p.stock 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.id = ? AND c.user_id = ?
    ");
    $stmt->execute([$cart_id, $_SESSION['user_id']]);
    $current_stock = $stmt->fetchColumn();

    if ($qty <= $current_stock) {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$qty, $cart_id, $_SESSION['user_id']]);
    }
    header("Location: cart.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.quantity, p.* 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

$payment_methods = [
    'Bank Transfer' => [
        'BCA' => '111111',
        'BNI' => '222222',
        'Mandiri' => '333333',
        'BRI' => '444444'
    ],
    'E-Wallet' => [
        'Gopay' => '0811111111',
        'ShopeePay' => '08111111111'
    ]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart_items)) {
    $payment_method = $_POST['payment_method'] ?? '';
    if (!$payment_method) {
        $error = "Silakan pilih metode pembayaran.";
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status, payment_method) VALUES (?, ?, 'pending', ?)");
            $stmt->execute([$_SESSION['user_id'], $total, $payment_method]);
            $order_id = $pdo->lastInsertId();

            foreach ($cart_items as $item) {
                // Re-verify stock inside transaction
                $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
                $stmt->execute([$item['id']]);
                $current_stock = $stmt->fetchColumn();

                if ($current_stock < $item['quantity']) {
                    throw new Exception("Stok produk '" . $item['name'] . "' tidak mencukupi.");
                }

                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, item_id, item_type, quantity, price) VALUES (?, ?, 'product', ?, ?)");
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);

                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['id']]);
            }

            // Clear cart
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);

            $pdo->commit();
            $success = true;
            $cart_items = [];
            $total = 0;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Keranjang Belanja</h1>

        <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-8 rounded-lg text-center">
            <i class="fas fa-check-circle text-5xl mb-4"></i>
            <h2 class="text-2xl font-bold mb-2">Pesanan Berhasil Dibuat!</h2>
            <p class="mb-6">Silakan lakukan pembayaran sesuai metode yang dipilih dan upload bukti transfer di Dashboard.</p>
            <a href="customer/dashboard.php" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition">Ke Dashboard Saya</a>
        </div>
        <?php elseif (empty($cart_items)): ?>
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-200 mb-4"></i>
            <p class="text-gray-500 text-lg mb-6">Keranjang belanja Anda kosong.</p>
            <a href="produk.php" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition">Mulai Belanja</a>
        </div>
        <?php else: ?>
        <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6">
            <?php echo $error; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                        <table class="w-full">
                            <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
                                <tr>
                                    <th class="px-6 py-4 text-left">Produk</th>
                                    <th class="px-6 py-4 text-center">Harga</th>
                                    <th class="px-6 py-4 text-center">Jumlah</th>
                                    <th class="px-6 py-4 text-right">Subtotal</th>
                                    <th class="px-6 py-4"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="" class="w-12 h-12 rounded-lg object-cover">
                                            <span class="font-medium text-gray-800"><?php echo htmlspecialchars($item['name']); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-600">
                                        Rp <?php echo number_format($item['price'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="?update=<?php echo $item['cart_id']; ?>&qty=<?php echo $item['quantity'] - 1; ?>" class="text-gray-400 hover:text-green-600"><i class="fas fa-minus-circle"></i></a>
                                            <span class="w-8 text-center font-bold"><?php echo $item['quantity']; ?></span>
                                            <a href="?update=<?php echo $item['cart_id']; ?>&qty=<?php echo $item['quantity'] + 1; ?>" class="text-gray-400 hover:text-green-600"><i class="fas fa-plus-circle"></i></a>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-green-700">
                                        Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="?remove=<?php echo $item['cart_id']; ?>" class="text-red-400 hover:text-red-600 transition" onclick="return confirm('Hapus item ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Ringkasan Pesanan</h2>
                        
                        <!-- Payment Methods Selection -->
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-3">Metode Pembayaran</label>
                            <div class="space-y-4">
                                <?php foreach ($payment_methods as $group => $options): ?>
                                    <div class="border rounded-lg p-3 bg-gray-50">
                                        <p class="text-xs font-bold text-gray-400 uppercase mb-2"><?php echo $group; ?></p>
                                        <div class="space-y-2">
                                            <?php foreach ($options as $name => $number): ?>
                                                <label class="flex items-center gap-3 p-2 bg-white rounded border border-gray-100 cursor-pointer hover:border-green-500 transition">
                                                    <input type="radio" name="payment_method" value="<?php echo "$name ($number)"; ?>" class="text-green-600 focus:ring-green-500" required>
                                                    <div class="flex flex-col">
                                                        <span class="text-sm font-bold text-gray-800"><?php echo $name; ?></span>
                                                        <span class="text-xs text-gray-500">VA/No: <?php echo $number; ?></span>
                                                    </div>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-4 text-gray-600">
                            <span>Total Barang</span>
                            <span><?php echo count($cart_items); ?></span>
                        </div>
                        <div class="flex justify-between items-center mb-6 pt-4 border-t border-gray-100">
                            <span class="text-lg font-bold text-gray-800">Total Harga</span>
                            <span class="text-2xl font-black text-green-700">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-green-700 transition shadow-lg shadow-green-100 flex items-center justify-center gap-2">
                            <i class="fas fa-lock"></i> Buat Pesanan
                        </button>
                        
                        <p class="text-center text-gray-400 text-xs mt-4">
                            Dengan menekan tombol, Anda setuju dengan syarat dan ketentuan kami.
                        </p>
                    </div>
                </div>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
