<?php
require_once 'includes/db.php';
include 'includes/header.php';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    $participant_name = trim($_POST['participant_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $participant_count = max(1, intval($_POST['participant_count'] ?? 1));
    $training_date = $_POST['training_date'] ?? '';
    $notes = trim($_POST['notes'] ?? '');
    $training_id = intval($_POST['training_id'] ?? 0);
    $payment_method = $_POST['payment_method'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM training WHERE id = ?");
    $stmt->execute([$training_id]);
    $training = $stmt->fetch();

    if ($training) {
        $total_price = $training['price'] * $participant_count;

        if ($participant_name && $phone && $training_date && $payment_method) {
            try {
                $stmt = $pdo->prepare("INSERT INTO training_registrations (user_id, participant_name, phone, participant_count, training_date, notes, total_price, bonus_item, status, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)");
                $stmt->execute([$_SESSION['user_id'], $participant_name, $phone, $participant_count, $training_date, $notes, $total_price, $training['bonus'], $payment_method]);
                $success = true;
            } catch (Exception $e) {
                $error = "Terjadi kesalahan: " . $e->getMessage();
            }
        } else {
            $error = "Harap isi semua bidang yang diperlukan.";
        }
    } else {
        $error = "Program pelatihan tidak ditemukan.";
    }
}

$training_list = $pdo->query("SELECT * FROM training ORDER BY id")->fetchAll();
$selected_training = $_GET['training_id'] ?? ($training_list[0]['id'] ?? null);
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-800 mb-3">Program Pelatihan Budidaya Anggur</h1>
            <p class="text-gray-600">Tingkatkan skill dan pengetahuan Anda bersama ahli anggur berpengalaman</p>
        </div>

        <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-8 rounded-lg text-center">
            <i class="fas fa-check-circle text-5xl mb-4"></i>
            <h2 class="text-2xl font-bold mb-2">Pendaftaran Berhasil!</h2>
            <p class="mb-6">Terima kasih telah mendaftar. Tim kami akan menghubungi Anda untuk konfirmasi.</p>
            <a href="index.php" class="bg-green-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-green-700 transition">Kembali ke Beranda</a>
        </div>
        <?php else: ?>
        <!-- Training Programs -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <?php foreach ($training_list as $t): ?>
            <div class="bg-white rounded-xl shadow-md p-6 border-2 <?php echo $selected_training == $t['id'] ? 'border-green-500' : 'border-transparent'; ?> hover:shadow-lg transition">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($t['name']); ?></h3>
                    <?php if ($selected_training == $t['id']): ?>
                    <span class="bg-green-500 text-white text-xs px-2 py-1 rounded">Dipilih</span>
                    <?php endif; ?>
                </div>
                <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars($t['description']); ?></p>
                <div class="flex flex-wrap gap-3 mb-4">
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                        Rp <?php echo number_format($t['price'], 0, ',', '.'); ?> / orang
                    </span>
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                        Bonus: <?php echo htmlspecialchars($t['bonus']); ?>
                    </span>
                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                        <i class="fas fa-users mr-1"></i> Max <?php echo $t['max_participants']; ?> orang
                    </span>
                </div>
                <a href="pelatihan.php?training_id=<?php echo $t['id']; ?>" class="block w-full text-center bg-green-600 text-white py-2 rounded-lg font-bold hover:bg-green-700 transition">
                    Pilih Program Ini
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Registration Form -->
        <?php if ($selected_training): ?>
        <?php
        $stmt = $pdo->prepare("SELECT * FROM training WHERE id = ?");
        $stmt->execute([$selected_training]);
        $current_training = $stmt->fetch();
        ?>
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Formulir Pendaftaran</h2>

            <?php if ($error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded mb-6">
                <i class="fas fa-info-circle mr-2"></i>
                Silakan <a href="login.php" class="font-bold underline">login</a> atau <a href="register.php" class="font-bold underline">daftar</a> terlebih dahulu untuk mendaftar pelatihan.
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <input type="hidden" name="training_id" value="<?php echo $current_training['id']; ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap *</label>
                        <input type="text" name="participant_name" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="Nama peserta utama">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon *</label>
                        <input type="tel" name="phone" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Peserta</label>
                        <input type="number" name="participant_count" id="participant_count" value="1" min="1" max="<?php echo $current_training['max_participants']; ?>" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" onchange="updateTrainingTotal(<?php echo $current_training['price']; ?>)">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pelatihan *</label>
                        <input type="date" name="training_date" required class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" min="<?php echo date('Y-m-d', strtotime('+7 days')); ?>">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="Pengalaman berkebun sebelumnya, pertanyaan, dll."></textarea>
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

                <div class="bg-green-50 rounded-xl p-6">
                    <div class="flex justify-between items-center text-lg font-bold mb-2">
                        <span>Biaya per orang:</span>
                        <span>Rp <?php echo number_format($current_training['price'], 0, ',', '.'); ?></span>
                    </div>
                    <div class="flex justify-between items-center text-lg font-bold mb-4">
                        <span>Bonus:</span>
                        <span class="text-yellow-600"><?php echo htmlspecialchars($current_training['bonus']); ?></span>
                    </div>
                    <div class="flex justify-between items-center text-xl font-bold pt-4 border-t border-green-200">
                        <span>Total Biaya:</span>
                        <span class="text-green-700 text-2xl" id="training_total">Rp <?php echo number_format($current_training['price'], 0, ',', '.'); ?></span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-green-700 transition shadow-lg flex items-center justify-center gap-2" <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function updateTrainingTotal(price) {
    const count = document.getElementById('participant_count').value;
    const total = count * price;
    document.getElementById('training_total').innerText = 'Rp ' + total.toLocaleString('id-ID');
}
</script>

<?php include 'includes/footer.php'; ?>
