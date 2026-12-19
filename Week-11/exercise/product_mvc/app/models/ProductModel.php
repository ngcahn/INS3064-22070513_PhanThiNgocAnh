<?php

require_once __DIR__ . '/Model.php';

class ProductModel extends Model
{
    protected string $table = 'products';

    public function validate(array $data): array
    {
        $errors = [];

        $name = trim($data['name'] ?? '');
        $price = $data['price'] ?? '';

        if ($name === '') {
            $errors['name'] = 'Product name is required.';
        }

        if ($price === '' || !is_numeric($price) || $price < 0) {
            $errors['price'] = 'Price must be a valid non-negative number.';
        }

        return $errors;
    }
}
