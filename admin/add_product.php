<?php
// admin/add_product.php - Halaman untuk menambahkan produk

require_once '../includes/db.php';

// Cek apakah user sudah login sebagai admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $category_id = $_POST['category_id'] ?? null;

    if ($name && $price) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, category_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $stock, $category_id]);
            $product_id = $pdo->lastInsertId();
            
            // Handle file uploads (PNG/JPG only)
            $uploaded_count = 0;
            if (!empty($_FILES['images']['name'][0])) {
                $upload_dir = __DIR__ . '/../uploads/product_images/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $allowed_exts = ['png', 'jpg', 'jpeg'];
                
                foreach ($_FILES['images']['name'] as $key => $image_name) {
                    if (empty($image_name)) continue;
                    
                    $tmp_name = $_FILES['images']['tmp_name'][$key];
                    $error_code = $_FILES['images']['error'][$key];
                    
                    // Cek error upload
                    if ($error_code !== UPLOAD_ERR_OK) {
                        $error .= "Error upload file $image_name: kode $error_code<br>";
                        continue;
                    }
                    
                    // Cek apakah file temporary ada
                    if (!is_uploaded_file($tmp_name)) {
                        $error .= "File $image_name bukan file upload yang valid!<br>";
                        continue;
                    }
                    
                    $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowed_exts)) {
                        $error .= "Ekstensi file $image_name tidak didukung!<br>";
                        continue;
                    }
                    
                    $new_name = uniqid('img_', true) . '.' . $ext;
                    $image_path = $upload_dir . $new_name;
                    
                    if (move_uploaded_file($tmp_name, $image_path)) {
                        $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                        $stmt->execute([$product_id, '/uploads/product_images/' . $new_name]);
                        $uploaded_count++;
                    } else {
                        $error .= "Gagal memindahkan file $image_name!<br>";
                    }
                }
            }
            
            $message = "Produk berhasil ditambahkan.";
            if ($uploaded_count > 0) {
                $message .= " ($uploaded_count gambar diupload)";
            }
            
        } catch (PDOException $e) {
            $error = "Error database: " . $e->getMessage();
        }
    } else {
        $error = "Nama dan harga produk wajib diisi.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
</head>
<body>
    <h1>Tambah Produk</h1>
    <?php if ($message): ?>
        <p style="color: green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <label for="name">Nama Produk:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="description">Deskripsi:</label>
        <textarea id="description" name="description"></textarea><br>

        <label for="price">Harga:</label>
        <input type="number" id="price" name="price" required><br>

        <label for="stock">Stok:</label>
        <input type="number" id="stock" name="stock"><br>

        <label for="category_id">ID Kategori:</label>
        <input type="number" id="category_id" name="category_id"><br>

        <label for="images">Unggah Gambar Produk:</label>
        <input type="file" id="images" name="images[]" multiple><br>

        <button type="submit">Tambah Produk</button>
    </form>
</body>
</html>