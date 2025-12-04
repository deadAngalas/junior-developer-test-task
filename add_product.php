<?php
declare(strict_types=1);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/db.php';
require 'classes/DVD.php';
require 'classes/Book.php';
require 'classes/Furniture.php';

$db = new Database();
$conn = $db->connect();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    Product::saveFromPost($conn, $error);
}

$productTypes = ['DVD', 'Book', 'Furniture'];
$selectedType = $_POST['productType'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<header>
  <div class="header-container">
    <h1>Product Add</h1>
  </div>
</header>

<div class="hr-wrapper">
    <hr>
</div>

<main>
    <form id="product_form" method="POST" novalidate>
        <div class="form-row">
            <label>SKU: <input type="text" id="sku" name="sku" value="<?= htmlspecialchars($_POST['sku'] ?? '') ?>" required></label>
        </div>
        <div class="form-row">
            <label>Name: <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '')?>" required></label>
        </div>
        <div class="form-row">
            <label>Price ($): <input type="number" step="0.01" id="price" name="price" min="0" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required></label>
        </div>

        <div class="form-row">
                <label>Type Switcher:
                    <select id="productType" name="productType" required>
                        <option value="">Select Type</option>
                        <?php foreach ($productTypes as $type): ?>
                            <option value="<?= htmlspecialchars($type) ?>" <?= $selectedType === $type ? 'selected' : '' ?>>
                                <?= htmlspecialchars($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

        <div id="dynamic-fields"></div>

        <?php if ($error): ?>
            <p id="error-message" style="color:red;font-weight:bold;"><?= $error ?></p>
        <?php endif; ?>

        <div class="d-flex justify-content-start gap-2 my-3">
            <button type="submit" class="btn btn-secondary" name="save">Save</button>
            <a href="index.php" class="btn btn-dark">Cancel</a>
        </div>
    </form>

    <script>
        const productType = document.getElementById('productType');
        const dynamicFields = document.getElementById('dynamic-fields');

        function loadDynamicFields(type) {
            if (!type) {
                dynamicFields.innerHTML = '';
                return;
            }

            fetch(`get_fields.php?type=${type}`)
                .then(response => response.text())
                .then(html => dynamicFields.innerHTML = html)
                .catch(err => {
                    dynamicFields.innerHTML = '<p style="color:red;">Error loading fields.</p>';
                    console.error(err);
                });
        }

        productType.addEventListener('change', function() {
            loadDynamicFields(this.value);
        });

        window.addEventListener('DOMContentLoaded', () => {
            const selectedType = productType.value;
            if (selectedType) {
                loadDynamicFields(selectedType);
            }
        });
        </script>
</main>

</body>
<?php
include 'includes/footer.php';
?>
</html>