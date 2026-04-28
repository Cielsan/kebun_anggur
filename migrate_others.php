<?php
require_once 'includes/db.php';

try {
    // Migrasi service_bookings
    try {
        $pdo->exec("ALTER TABLE service_bookings ADD COLUMN payment_method TEXT");
        echo "Kolom payment_method berhasil ditambahkan ke service_bookings.<br>";
    } catch (PDOException $e) {}
    
    try {
        $pdo->exec("ALTER TABLE service_bookings ADD COLUMN payment_proof TEXT");
        echo "Kolom payment_proof berhasil ditambahkan ke service_bookings.<br>";
    } catch (PDOException $e) {}

    // Migrasi training_registrations
    try {
        $pdo->exec("ALTER TABLE training_registrations ADD COLUMN payment_method TEXT");
        echo "Kolom payment_method berhasil ditambahkan ke training_registrations.<br>";
    } catch (PDOException $e) {}
    
    try {
        $pdo->exec("ALTER TABLE training_registrations ADD COLUMN payment_proof TEXT");
        echo "Kolom payment_proof berhasil ditambahkan ke training_registrations.<br>";
    } catch (PDOException $e) {}

    echo "Migrasi layanan dan pelatihan selesai.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
