<?php
// admin/add_training.php - Halaman untuk menambahkan pelatihan

require_once '../includes/db.php';
require_once 'check_admin.php'; // Pastikan hanya admin yang dapat mengakses

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $date = $_POST['date'] ?? '';
    $location = $_POST['location'] ?? '';

    if ($title && $date && $location) {
        $stmt = $pdo->prepare("INSERT INTO trainings (title, description, date, location) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $date, $location]);
        echo "Pelatihan berhasil ditambahkan.";
    } else {
        echo "Judul, tanggal, dan lokasi wajib diisi.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelatihan</title>
</head>
<body>
    <h1>Tambah Pelatihan</h1>
    <form method="POST">
        <label for="title">Judul Pelatihan:</label>
        <input type="text" id="title" name="title" required><br>

        <label for="description">Deskripsi:</label>
        <textarea id="description" name="description"></textarea><br>

        <label for="date">Tanggal:</label>
        <input type="date" id="date" name="date" required><br>

        <label for="location">Lokasi:</label>
        <input type="text" id="location" name="location" required><br>

        <button type="submit">Tambah Pelatihan</button>
    </form>
</body>
</html>