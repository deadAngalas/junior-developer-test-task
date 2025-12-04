<?php

class Book extends Product
{
    public function __construct($db) {
        parent::__construct($db);
        $this->type = "Book";
    }

    public function setAttribute($weight): void {
        $this->attribute = (string)$weight;
    }

    public function getAttribute(): string {
        return "Weight: {$this->attribute} KG";
    }

    public static function getFieldTemplate(): string {
        return '<label>Weight (KG): 
                  <input type="number" id="weight" min="0" step="0.1" name="weight" 
                         value="' . htmlspecialchars($_POST['weight'] ?? '') . '" required>
                </label>';
    }

    public function extractAttributeFromPost(array $post): string
    {
        return trim($post['weight'] ?? '');
    }

    public function validateAttribute(): ?string
    {
        return $this->isPositiveNumber($this->attribute) ? null : "Please, provide the data of indicated type";
    }
}
?>