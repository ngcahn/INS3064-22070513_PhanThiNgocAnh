<?php

require_once 'config.php';

$categories = $pdo->query(
    "SELECT * FROM categories ORDER BY name"
)->fetchAll();

$errors = [];

$name = '';
$categoryId = '';
$price = '';
$stock = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if ($name === '') {
        $errors[] = 'Product name is required.';
    }

    if (!is_numeric($price) || $price <= 0) {
        $errors[] = 'Price must be greater than zero.';
    }

    if (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
        $errors[] = 'Stock must be zero or greater.';
    }

    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM categories WHERE id = ?"
    );
    $check->execute([$categoryId]);

    if (!$check->fetchColumn()) {
        $errors[] = 'Please select a valid category.';
    }

    $image = null;

    if (empty($errors)) {
        try {
            $image = uploadProductImage();

            $stmt = $pdo->prepare("
                INSERT INTO products
                (name, category_id, price, stock, description, image)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $name,
                $categoryId,
                $price,
                $stock,
                $description,
                $image
            ]);

            setFlash('Product created successfully.');
            header('Location: index.php');
            exit;

        } catch (Throwable $e) {
            if ($image && file_exists(__DIR__ . '/uploads/' . $image)) {
                unlink(__DIR__ . '/uploads/' . $image);
            }

            $errors[] = $e->getMessage();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Add New Product</h1>

    <?php foreach ($errors as $error): ?>
        <div class="flash error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Product Name</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($name) ?>">

        <label>Category</label>
        <select name="category_id">
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"
                    <?= $categoryId == $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Price</label>
        <input type="number" name="price" step="0.01"
               value="<?= htmlspecialchars((string)$price) ?>">

        <label>Stock</label>
        <input type="number" name="stock"
               value="<?= htmlspecialchars((string)$stock) ?>">

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($description) ?></textarea>

        <label>Product Image (Maximum 2 MB)</label>
        <input type="file" name="image"
               accept=".jpg,.jpeg,.png,.gif,.webp">

        <button type="submit">Save Product</button>

    </form>

    <a href="index.php">Back to Products</a>

</div>

</body>
</html>
