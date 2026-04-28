<?php
// Jalankan file ini sekali, lalu hapus demi keamanan!
require_once __DIR__ . '/includes/db.php';

$username = 'admin';
$password = 'admin123'; // Ganti jika ingin password lain
$role = 'admin';

// Cek apakah user admin sudah ada
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    echo "Akun admin sudah ada.";
    exit;
}

// Hash password (gunakan password_hash untuk keamanan lebih baik)
$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->execute([$username, $hashed, $role]);
echo "Akun admin berhasil dibuat! Username: admin, Password: admin123";
