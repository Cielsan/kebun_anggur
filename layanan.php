<?php
require_once 'includes/db.php';
include 'includes/header.php';

$service_price = 250000;
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $visit_date = $_POST['visit_date'] ?? '';
    $visit_count = max(1, intval($_POST['visit_count'] ?? 1));
    $notes = trim($_POST['notes'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';
    $total_price = $service_price * $visit_count;

    if ($customer_name && $phone && $address && $visit_date && $payment_method) {
        try {
            $stmt = $pdo->prepare("INSERT INTO service_bookings (user_id, customer_name, phone, address, visit_date, visit_count, notes, total_price, status, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)");
            $stmt->execute([$_SESSION['user_id'], $customer_name, $phone, $address, $visit_date, $visit_count, $notes, $total_price, $payment_method]);
            $success = true;
        } catch (Exception $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    } else {
        $error = "Harap isi semua bidang yang diperlukan.";
    }
}
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-800 mb-3">Layanan Perawatan Anggur</h1>
            <p class="text-gray-600">Tim ahli kami siap merawat tanaman anggur Anda langsung di lokasi</p>
        </div>

        <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-8 rounded-lg text-center">
            <i class="fas fa-check-circle text-5xl mb-4"></i>
            <h2 class="text-2xl font-bold mb-2">Pemesanan Berhasil!</h2>
            <p class="mb-6">Terima kasih. Tim kami akan menghubungi Anda untuk konfirmasi.</p>
            <a href="index.php" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition">Kembali ke Beranda</a>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-xl shadow-lg p-8">
            <!-- Info Layanan -->
            <div class="bg-green-50 rounded-xl p-6 mb-8">
                <div class="flex flex-wrap gap-6 justify-center text-center">
                    <div>
                        <div class="text-3xl font-bold text-green-700">Rp 250.000</div>
                        <div class="text-gray-600 text-sm">per kunjungan</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-green-700">GRATIS</div>
                        <div class="text-gray-600 text-sm">konsultasi</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-green-700">2-3 jam</div>
                        <div class="text-gray-600 text-sm">per sesi</div>
                    </div>
                </div>
            </div>

            <?php if ($error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded mb-6">
                <i class="fas fa-info-circle mr-2"></i>
                Silakan <a href="login.php" class="font-bold underline">login</a> atau <a href="register.php" class="font-bold underline">daftar</a> terlebih dahulu untuk memesan layanan.
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap *</label>
                        <input type="text" name="customer_name" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="Masukkan nama lengkap">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon *</label>
                        <input type="tel" name="phone" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Lengkap *</label>
                    <textarea name="address" required rows="3" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="Masukkan alamat lengkap termasuk kota dan kode pos"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Kunjungan *</label>
                        <input type="date" name="visit_date" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Kunjungan</label>
                        <input type="number" name="visit_count" id="visit_count" value="1" min="1" max="10" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" onchange="updateTotal()">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="Deskripsikan kondisi tanaman anggur Anda, jenis anggur, masalah yang dihadapi, dll."></textarea>
                </div>

                <!-- Payment Methods Selection -->
                <div class="bg-gray-50 rounded-xl p-6">
                    <label class="block text-sm font-bold text-gray-700 mb-4">Metode Pembayaran *</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php 
                        $payment_methods = [
                            'Bank Transfer' => ['BCA' => '111111', 'BNI' => '222222', 'Mandiri' => '333333', 'BRI' => '444444'],
                            'E-Wallet' => ['Gopay' => '0811111111', 'ShopeePay' => '08111111111']
                        ];
                        foreach ($payment_methods as $group => $options): ?>
                            <div class="space-y-3">
                                <p class="text-xs font-bold text-gray-400 uppercase"><?php echo $group; ?></p>
                                <div class="grid gap-2">
                                    <?php foreach ($options as $name => $number): ?>
                                        <label class="flex items-center gap-3 p-3 bg-white rounded-lg border border-gray-200 cursor-pointer hover:border-green-500 transition">
                                            <input type="radio" name="payment_method" value="<?php echo "$name ($number)"; ?>" class="text-green-600 focus:ring-green-500" required>
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-gray-800"><?php echo $name; ?></span>
                                                <span class="text-xs text-gray-500">No: <?php echo $number; ?></span>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="flex justify-between items-center text-lg font-bold">
                        <span>Total Biaya:</span>
                        <span class="text-green-700 text-2xl" id="total_display">Rp 250.000</span>
                    </div>
                    <p class="text-gray-500 text-sm mt-2">*Biaya sudah termasuk konsultasi gratis</p>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-green-700 transition shadow-lg flex items-center justify-center gap-2" <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                    <i class="fas fa-calendar-check"></i> Pesan Sekarang
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function updateTotal() {
    const count = document.getElementById('visit_count').value;
    const total = count * 250000;
    document.getElementById('total_display').innerText = 'Rp ' + total.toLocaleString('id-ID');
}
</script>

<?php include 'includes/footer.php'; ?>
