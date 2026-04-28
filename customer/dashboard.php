<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch product orders
$stmt = $pdo->prepare("
    SELECT o.*, oi.item_id, oi.item_type, oi.quantity, oi.price as unit_price,
           CASE
               WHEN oi.item_type = 'product' THEN p.name
               ELSE s.name
           END as item_name,
           'order' as type
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN products p ON oi.item_id = p.id AND oi.item_type = 'product'
    LEFT JOIN services s ON oi.item_id = s.id AND oi.item_type = 'service'
    WHERE o.user_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

// Handle Proof Upload
$upload_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_proof'])) {
    $item_id = intval($_POST['item_id']);
    $type = $_POST['type']; // 'order', 'service', or 'training'
    $file = $_FILES['payment_proof'];

    if ($file['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $filename = 'proof_' . $type . '_' . $item_id . '_' . time() . '.' . $ext;
            $upload_path = '../uploads/payment_proofs/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                if ($type === 'order') {
                    $stmt = $pdo->prepare("UPDATE orders SET payment_proof = ?, status = 'waiting_approval' WHERE id = ? AND user_id = ?");
                } elseif ($type === 'service') {
                    $stmt = $pdo->prepare("UPDATE service_bookings SET payment_proof = ?, status = 'waiting_approval' WHERE id = ? AND user_id = ?");
                } elseif ($type === 'training') {
                    $stmt = $pdo->prepare("UPDATE training_registrations SET payment_proof = ?, status = 'waiting_approval' WHERE id = ? AND user_id = ?");
                }
                $stmt->execute([$filename, $item_id, $user_id]);
                header("Location: dashboard.php?upload_success=1");
                exit;
            } else {
                $upload_error = "Gagal mengunggah file.";
            }
        } else {
            $upload_error = "Format file tidak didukung (Gunakan JPG/PNG).";
        }
    } else {
        $upload_error = "Terjadi kesalahan saat mengunggah.";
    }
}

// Fetch service bookings
$stmt = $pdo->prepare("SELECT * FROM service_bookings WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$service_bookings = $stmt->fetchAll();

// Fetch training registrations
$stmt = $pdo->prepare("SELECT * FROM training_registrations WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$training_registrations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kebun Anggur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-green-700 text-white shadow-lg">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="../index.php" class="text-2xl font-bold flex items-center gap-2">
                <i class="fas fa-grapes"></i> Kebun Anggur
            </a>
            <div class="flex items-center gap-4">
                <span class="font-semibold">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-600 px-4 py-1 rounded transition text-sm">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-10">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Saya</h1>
            <a href="../index.php" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                <i class="fas fa-home"></i> Beranda
            </a>
        </div>

        <!-- Orders -->
        <section class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-shopping-bag text-green-600"></i> Pesanan Produk
                </h2>
                <?php if (isset($_GET['upload_success'])): ?>
                    <span class="bg-green-100 text-green-700 px-4 py-1 rounded-lg text-sm font-bold animate-pulse">
                        <i class="fas fa-check-circle"></i> Bukti pembayaran berhasil diunggah!
                    </span>
                <?php endif; ?>
                <?php if ($upload_error): ?>
                    <span class="bg-red-100 text-red-700 px-4 py-1 rounded-lg text-sm font-bold">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $upload_error; ?>
                    </span>
                <?php endif; ?>
            </div>
            <?php if (empty($orders)): ?>
                <div class="bg-white p-8 rounded-xl shadow-sm text-center border border-gray-100">
                    <i class="fas fa-shopping-bag text-4xl text-gray-200 mb-3"></i>
                    <p class="text-gray-500">Belum ada pesanan produk.</p>
                    <a href="../produk.php" class="text-green-600 font-bold hover:underline mt-2 inline-block">Mulai belanja</a>
                </div>
            <?php else: ?>
                <div class="grid gap-6">
                    <?php 
                    $unique_orders = [];
                    foreach ($orders as $o) {
                        if (!isset($unique_orders[$o['id']])) {
                            $unique_orders[$o['id']] = $o;
                            $unique_orders[$o['id']]['items'] = [];
                        }
                        $unique_orders[$o['id']]['items'][] = $o;
                    }
                    foreach ($unique_orders as $o): 
                    ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gray-50/50">
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Order ID: #<?php echo $o['id']; ?></p>
                                <p class="text-sm text-gray-500"><?php echo date('d M Y, H:i', strtotime($o['created_at'])); ?></p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-500">Metode: <span class="font-bold text-gray-700"><?php echo htmlspecialchars($o['payment_method'] ?? 'N/A'); ?></span></span>
                                <span class="px-4 py-1 rounded-full text-xs font-bold <?php 
                                    echo $o['status'] === 'completed' ? 'bg-green-100 text-green-700' : 
                                        ($o['status'] === 'waiting_approval' ? 'bg-blue-100 text-blue-700' : 
                                        ($o['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')); 
                                ?>">
                                    <?php 
                                    $status_labels = [
                                        'pending' => 'MENUNGGU PEMBAYARAN',
                                        'waiting_approval' => 'MENUNGGU VERIFIKASI',
                                        'completed' => 'SELESAI',
                                        'cancelled' => 'DIBATALKAN'
                                    ];
                                    echo $status_labels[$o['status']] ?? strtoupper($o['status']); 
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-6 border-t border-gray-100">
                            <div class="space-y-4 mb-6">
                                <?php foreach ($o['items'] as $item): ?>
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-700"><?php echo htmlspecialchars($item['item_name']); ?> <span class="text-gray-400">x<?php echo $item['quantity']; ?></span></span>
                                    <span class="font-medium">Rp <?php echo number_format($item['unit_price'] * $item['quantity'], 0, ',', '.'); ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="flex flex-col md:flex-row justify-between items-end md:items-center pt-4 border-t border-dashed border-gray-200 gap-4">
                                <div>
                                    <p class="text-gray-500 text-xs uppercase mb-1">Total Pembayaran</p>
                                    <p class="text-2xl font-black text-green-700">Rp <?php echo number_format($o['total_price'], 0, ',', '.'); ?></p>
                                </div>

                                <?php if ($o['status'] === 'pending'): ?>
                                    <div class="w-full md:w-auto">
                                        <form method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                                            <input type="hidden" name="item_id" value="<?php echo $o['id']; ?>">
                                            <input type="hidden" name="type" value="order">
                                            <div class="relative">
                                                <input type="file" name="payment_proof" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="this.nextElementSibling.innerText = this.files[0].name">
                                                <div class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg text-sm border-2 border-dashed border-gray-300 hover:border-green-500 transition truncate max-w-[200px]">
                                                    <i class="fas fa-upload mr-2"></i> Pilih Bukti Transfer
                                                </div>
                                            </div>
                                            <button type="submit" name="upload_proof" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition shadow-sm">
                                                Kirim Bukti
                                            </button>
                                        </form>
                                    </div>
                                <?php elseif ($o['status'] === 'waiting_approval'): ?>
                                    <div class="flex items-center gap-2 text-blue-600 font-bold bg-blue-50 px-4 py-2 rounded-lg border border-blue-100">
                                        <i class="fas fa-clock"></i>
                                        <span>Bukti Sedang Diverifikasi Admin</span>
                                    </div>
                                <?php elseif ($o['status'] === 'completed' && $o['payment_proof']): ?>
                                    <a href="../uploads/payment_proofs/<?php echo $o['payment_proof']; ?>" target="_blank" class="text-green-600 text-sm font-bold hover:underline">
                                        <i class="fas fa-image"></i> Lihat Bukti Pembayaran
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Service Bookings -->
        <section class="mb-12">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="fas fa-tools text-green-600"></i> Pesanan Layanan Perawatan
            </h2>
            <?php if (empty($service_bookings)): ?>
                <div class="bg-white p-8 rounded-xl shadow-sm text-center border border-gray-100">
                    <i class="fas fa-tools text-4xl text-gray-200 mb-3"></i>
                    <p class="text-gray-500">Belum ada pesanan layanan.</p>
                    <a href="../layanan.php" class="text-green-600 font-bold hover:underline mt-2 inline-block">Pesan layanan</a>
                </div>
            <?php else: ?>
                <div class="grid gap-4">
                    <?php foreach ($service_bookings as $sb): ?>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="flex gap-4 items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-700">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800">Layanan Perawatan Anggur</h3>
                                    <p class="text-sm text-gray-500"><?php echo date('d M Y', strtotime($sb['visit_date'])); ?> • <?php echo $sb['visit_count']; ?> kunjungan</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Total</p>
                                <p class="text-xl font-bold text-green-700">Rp <?php echo number_format($sb['total_price'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <span class="text-xs text-gray-500">Metode: <span class="font-bold text-gray-700"><?php echo htmlspecialchars($sb['payment_method'] ?? 'N/A'); ?></span></span>
                                <span class="px-4 py-1 rounded-full text-xs font-bold <?php 
                                    echo $sb['status'] === 'completed' ? 'bg-green-100 text-green-700' : 
                                        ($sb['status'] === 'waiting_approval' ? 'bg-blue-100 text-blue-700' : 
                                        ($sb['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')); 
                                ?>">
                                    <?php 
                                    $sb_status_labels = [
                                        'pending' => 'MENUNGGU PEMBAYARAN',
                                        'waiting_approval' => 'MENUNGGU VERIFIKASI',
                                        'completed' => 'SELESAI',
                                        'cancelled' => 'DIBATALKAN'
                                    ];
                                    echo $sb_status_labels[$sb['status']] ?? strtoupper($sb['status']); 
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t flex flex-col md:flex-row justify-between items-center gap-4">
                            <div class="text-sm text-gray-600">
                                <p><i class="fas fa-map-marker-alt mr-2"></i><?php echo htmlspecialchars($sb['address']); ?></p>
                            </div>
                            
                            <?php if ($sb['status'] === 'pending'): ?>
                                <form method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                                    <input type="hidden" name="item_id" value="<?php echo $sb['id']; ?>">
                                    <input type="hidden" name="type" value="service">
                                    <div class="relative">
                                        <input type="file" name="payment_proof" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="this.nextElementSibling.innerText = this.files[0].name">
                                        <div class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg text-sm border-2 border-dashed border-gray-300 hover:border-green-500 transition truncate max-w-[200px]">
                                            <i class="fas fa-upload mr-2"></i> Bukti Bayar
                                        </div>
                                    </div>
                                    <button type="submit" name="upload_proof" class="bg-green-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-green-700 transition text-sm">
                                        Kirim
                                    </button>
                                </form>
                            <?php elseif ($sb['status'] === 'waiting_approval'): ?>
                                <span class="text-blue-600 text-xs font-bold italic"><i class="fas fa-clock mr-1"></i> Menunggu Verifikasi Admin</span>
                            <?php elseif ($sb['status'] === 'completed' && $sb['payment_proof']): ?>
                                <a href="../uploads/payment_proofs/<?php echo $sb['payment_proof']; ?>" target="_blank" class="text-green-600 text-xs font-bold hover:underline">
                                    <i class="fas fa-image mr-1"></i> Lihat Bukti Bayar
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Training Registrations -->
        <section>
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                <i class="fas fa-graduation-cap text-green-600"></i> Pendaftaran Pelatihan
            </h2>
            <?php if (empty($training_registrations)): ?>
                <div class="bg-white p-8 rounded-xl shadow-sm text-center border border-gray-100">
                    <i class="fas fa-graduation-cap text-4xl text-gray-200 mb-3"></i>
                    <p class="text-gray-500">Belum ada pendaftaran pelatihan.</p>
                    <a href="../pelatihan.php" class="text-green-600 font-bold hover:underline mt-2 inline-block">Daftar pelatihan</a>
                </div>
            <?php else: ?>
                <div class="grid gap-4">
                    <?php foreach ($training_registrations as $tr): ?>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="flex gap-4 items-center">
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-purple-700">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800">Pelatihan Budidaya Anggur</h3>
                                    <p class="text-sm text-gray-500"><?php echo date('d M Y', strtotime($tr['training_date'])); ?> • <?php echo $tr['participant_count']; ?> peserta</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Total</p>
                                <p class="text-xl font-bold text-green-700">Rp <?php echo number_format($tr['total_price'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <span class="text-xs text-gray-500">Metode: <span class="font-bold text-gray-700"><?php echo htmlspecialchars($tr['payment_method'] ?? 'N/A'); ?></span></span>
                                <span class="px-4 py-1 rounded-full text-xs font-bold <?php 
                                    echo $tr['status'] === 'completed' ? 'bg-green-100 text-green-700' : 
                                        ($tr['status'] === 'waiting_approval' ? 'bg-blue-100 text-blue-700' : 
                                        ($tr['status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')); 
                                ?>">
                                    <?php 
                                    $tr_status_labels = [
                                        'pending' => 'MENUNGGU PEMBAYARAN',
                                        'waiting_approval' => 'MENUNGGU VERIFIKASI',
                                        'completed' => 'SELESAI',
                                        'cancelled' => 'DIBATALKAN'
                                    ];
                                    echo $tr_status_labels[$tr['status']] ?? strtoupper($tr['status']); 
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t flex flex-col md:flex-row justify-between items-center gap-4">
                            <div class="flex items-center gap-2">
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-gift mr-1"></i> Bonus: <?php echo htmlspecialchars($tr['bonus_item']); ?>
                                </span>
                            </div>
                            
                            <?php if ($tr['status'] === 'pending'): ?>
                                <form method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                                    <input type="hidden" name="item_id" value="<?php echo $tr['id']; ?>">
                                    <input type="hidden" name="type" value="training">
                                    <div class="relative">
                                        <input type="file" name="payment_proof" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="this.nextElementSibling.innerText = this.files[0].name">
                                        <div class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg text-sm border-2 border-dashed border-gray-300 hover:border-green-500 transition truncate max-w-[200px]">
                                            <i class="fas fa-upload mr-2"></i> Bukti Bayar
                                        </div>
                                    </div>
                                    <button type="submit" name="upload_proof" class="bg-green-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-green-700 transition text-sm">
                                        Kirim
                                    </button>
                                </form>
                            <?php elseif ($tr['status'] === 'waiting_approval'): ?>
                                <span class="text-blue-600 text-xs font-bold italic"><i class="fas fa-clock mr-1"></i> Menunggu Verifikasi Admin</span>
                            <?php elseif ($tr['status'] === 'completed' && $tr['payment_proof']): ?>
                                <a href="../uploads/payment_proofs/<?php echo $tr['payment_proof']; ?>" target="_blank" class="text-green-600 text-xs font-bold hover:underline">
                                    <i class="fas fa-image mr-1"></i> Lihat Bukti Bayar
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
