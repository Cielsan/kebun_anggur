<?php
require 'includes/db.php';

echo "--- Categories ---\n";
$stmt = $pdo->query("SELECT * FROM categories");
print_r($stmt->fetchAll());

echo "\n--- Products ---\n";
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id");
print_r($stmt->fetchAll());
?>
