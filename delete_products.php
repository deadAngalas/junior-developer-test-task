<?php
declare(strict_types=1);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/classes/Product.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$selected = $_POST['selected_products'] ?? [];

if (!is_array($selected) || count($selected) === 0) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$conn = $db->connect();

$skus = array_filter(array_map('trim', $selected));

Product::deleteBySkus($conn, $skus);

header('Location: index.php');
exit;
