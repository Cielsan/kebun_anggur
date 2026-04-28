<?php
require_once 'includes/db.php';

$username = 'admin';
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user) {
    echo "Admin user exists in the database.\n";
    echo "Role: " . $user['role'] . "\n";
    if (password_verify('admin123', $user['password'])) {
        echo "Password 'admin123' is CORRECT for the admin user.\n";
    } else {
        echo "Password 'admin123' is INCORRECT for the admin user!\n";
    }
} else {
    echo "Admin user DOES NOT EXIST in the database!\n";
    
    // Attempt to create it if it doesn't exist
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    if ($stmt->execute([$username, $admin_password])) {
        echo "Default admin user created: admin / admin123\n";
    } else {
        echo "Failed to create default admin user!\n";
    }
}
?>
