<?php

require_once __DIR__ . '/Product.php';

class DVD extends Product
{
    public function __construct($db) {
        parent::__construct($db);
        $this->type = "DVD";
    }

    public function setAttribute($size): void {
        $this->attribute = (string)$size;
    }

    public function getAttribute(): string {
        return "Size: {$this->attribute} MB";
    }

    public static function getFieldTemplate(): string {
        return '<label>Size (MB): 
                  <input type="number" id="size" min="0" name="size" 
                         value="' . htmlspecialchars($_POST['size'] ?? '') . '" required>
                </label>';
    }

    public function extractAttributeFromPost(array $post): string
    {
        return trim($post['size'] ?? '');
    }

    public function validateAttribute(): ?string
    {
        return $this->isPositiveNumber($this->attribute) ? null : "Please, provide the data of indicated type";
    }
}
?>