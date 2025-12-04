<?php

class Furniture extends Product
{
    public function __construct($db) {
        parent::__construct($db);
        $this->type = "Furniture";
    }

    public function setAttribute($dimension): void {
       $this->attribute = trim((string)$dimension);
    }
    
    public function getAttribute(): string {
        return "Dimensions: {$this->attribute}";
    }

    public static function getFieldTemplate(): string {
        return '<label>Height (CM): 
                  <input type="number" id="height" min="0" name="height" 
                         value="' . htmlspecialchars($_POST['height'] ?? '') . '" required>
                </label>
                <label>Width (CM): 
                  <input type="number" id="width" min="0" name="width" 
                         value="' . htmlspecialchars($_POST['width'] ?? '') . '" required>
                </label>
                <label>Length (CM): 
                  <input type="number" id="length" min="0" name="length" 
                         value="' . htmlspecialchars($_POST['length'] ?? '') . '" required>
                </label>';
    }

    public function extractAttributeFromPost(array $post): string
    {
        $h = trim($post['height'] ?? '');
        $w = trim($post['width'] ?? '');
        $l = trim($post['length'] ?? '');
        return "{$h}x{$w}x{$l}";
    }

    public function validateAttribute(): ?string
    {
        return $this->validateDimensions($this->attribute)
            ? null
            : "Please, provide the data of indicated type";
    }

    private function validateDimensions(string $attr): bool
    {
        [$h, $w, $l] = explode('x', $attr . 'x0x0x0');
        return (
            is_numeric($h) && is_numeric($w) && is_numeric($l) &&
            $h > 0 && $w > 0 && $l > 0
        );
    }
}
?>