
<?php

require_once 'Model.php';

class ProductModel extends Model
{
    protected string $table = 'products';

    public function validate(array $data): array
    {
        $errors = [];

        if (empty(trim($data['name'] ?? ''))) {
            $errors['name'] = 'Product name is required.';
        }

        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
            $errors['price'] = 'Price must be a valid non-negative number.';
        }

        if (!isset($data['stock']) || filter_var($data['stock'], FILTER_VALIDATE_INT) === false || $data['stock'] < 0) {
            $errors['stock'] = 'Stock must be a non-negative integer.';
        }

        return $errors;
    }
}
