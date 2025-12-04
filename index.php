<?php
declare(strict_types=1);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/DVD.php';
require_once __DIR__ . '/classes/Book.php';
require_once __DIR__ . '/classes/Furniture.php';

$db = new Database();
$conn = $db->connect();

try {
    $products = Product::getAll($conn);
} catch (Throwable $e) {
    die('Error loading products: ' . $e->getMessage());
}
?>

<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product List</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <?php Product::displayProducts($products); ?>
<body>

<?php include 'includes/footer.php'; ?>
