<?php

abstract class Product
{
    protected $db;
    protected string $sku;
    protected string $name;
    protected float $price;
    protected string $type;
    protected string $attribute;

   public function __construct($db)
    {
        $this->db = $db;
    }

    public function setSku(string $sku): void
    {
        $this->sku = $sku;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setPrice(float $price): void
    {
        $this->price = $price;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getType(): string
    {
        return $this->type;
    }

    abstract public function setAttribute($value): void;

    abstract public function getAttribute(): string;

    abstract public static function getFieldTemplate(): string;

    abstract public function validateAttribute(): ?string;

    abstract public function extractAttributeFromPost(array $post): string;

    protected static function isPositiveNumber($value): bool
    {
        return is_numeric($value) && (float)$value > 0;
    }

    public static function getAll($db) {
        $result = $db->query("SELECT * FROM Product");
        $rows = [];

        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        $products = array();
        foreach ($rows as $row){
            $class = $row['Product_type'];
            $product = new $class($db);
            $product->setData($row);
            $products[] = $product;
        }
        return $products;
    }

    public function setData($row) {
        $this->setSku($row['SKU']);
        $this->setName($row['Product_name']);
        $this->setPrice($row['Price']);
        $this->setType($row['Product_type']);
        $this->setAttribute($row['Attribute']);
    }

    public function save($db) {
        $stmt = $db->prepare("INSERT INTO Product (SKU, Product_name, Price, Product_type, Attribute) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$this->sku, $this->name, $this->price, $this->type, $this->attribute]);
    }

    public function skuExists($sku) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Product WHERE sku = ?");
        if (!$stmt) {
            die("Prepare failed: " . $this->db->error);
        }
        $stmt->bind_param("s", $sku);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        return $count > 0;
    }

    public static function displayProducts(array $products): void
    {
        echo '<main>';
        echo '<form method="post" action="delete_products.php" id="deleteForm">';
        echo '<div class="d-flex justify-content-end gap-2 my-3">';
        echo '<a href="add_product.php" class="btn btn-secondary">ADD</a>';
        echo '<button type="submit" id="delete-product-btn" class="btn btn-dark">MASS DELETE</button>';
        echo '</div>';

        echo '<div class="products-container">';
        if (!empty($products)) {
            foreach ($products as $product) {
                echo '<div class="product-card">';
                echo '<input type="checkbox" class="delete-checkbox" name="selected_products[]" value="' . htmlspecialchars($product->getSku()) . '">';
                echo $product->getSku() . '<br>';
                echo $product->getName() . '<br>';
                echo number_format($product->getPrice(), 2) . ' $<br>';
                echo $product->getAttribute() . '<br>';
                echo '</div>';
            }
        } else {
            echo '<p>Products are out of stock!</p>';
        }
        echo '</div>';
        echo '</form>';
        echo '</main>';
    }

    public static function saveFromPost($db, ?string &$error = ''): void
    {
        $type  = $_POST['productType'] ?? '';
        $sku   = trim($_POST['sku'] ?? '');
        $name  = trim($_POST['name'] ?? '');
        $price = trim($_POST['price'] ?? '');

        $error = (!$sku || !$name || !$price || !$type)
            ? "Please, submit required data"
            : $error;

        $error = (!$error && !class_exists($type))
            ? "Invalid product type selected"
            : $error;

        $error = (!$error && (!is_numeric($price) || (float)$price <= 0))
            ? "Please, provide the data of indicated type"
            : $error;

        if ($error) return;

        $product = new $type($db);
        $product->setSku($sku);
        $product->setName($name);
        $product->setPrice((float)$price);
        $product->setType($type);

        $attributeValue = $product->extractAttributeFromPost($_POST);
        $product->setAttribute($attributeValue); 
        
        $attrError = $product->validateAttribute($attributeValue);
        if ($attrError) {
            $error = $attrError;
            return;
        }

        $error = (!$error && $product->skuExists($sku))
            ? "SKU already exists. Please use a unique identifier."
            : $error;

        if ($error) return;

        $product->setAttribute($attributeValue);
        $product->save($db);
        header("Location: index.php");
        exit();
    }

    public static function deleteBySkus($db, array $skus): void
    {
        if (count($skus) === 0) return;

        try {
            $placeholders = implode(',', array_fill(0, count($skus), '?'));
            $sql = "DELETE FROM Product WHERE SKU IN ($placeholders)";

            $stmt = $db->prepare($sql);
            if ($stmt === false) {
                throw new Exception('Prepare failed: ' . $db->error);
            }

            $types = str_repeat('s', count($skus));
            $params = [];
            $params[] = & $types;

            foreach ($skus as $i => $sku) {
                $params[] = & $skus[$i];
            }

            call_user_func_array([$stmt, 'bind_param'], $params);
            $stmt->execute();
            $stmt->close();
        } catch (Throwable $e) { }
    }

}
?>