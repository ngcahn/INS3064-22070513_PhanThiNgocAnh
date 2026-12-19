<?php

require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    exit('Product not found.');
}

$categories = $pdo->query(
    "SELECT * FROM categories ORDER BY name"
)->fetchAll();

$errors = [];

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

    if (empty($errors)) {
        try {
            $newImage = uploadProductImage();
            $image = $newImage ?? $product['image'];

            $stmt = $pdo->prepare("
                UPDATE products
                SET name = ?, category_id = ?, price = ?,
                    stock = ?, description = ?, image = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $name,
                $categoryId,
                $price,
                $stock,
                $description,
                $image,
                $id
            ]);

            if (
                $newImage &&
                $product['image'] &&
                file_exists(__DIR__ . '/uploads/' . $product['image'])
            ) {
                unlink(__DIR__ . '/uploads/' . $product['image']);
            }

            setFlash('Product updated successfully.');
            header('Location: index.php');
            exit;

        } catch (Throwable $e) {
            $errors[] = $e->getMessage();
        }
    }

    $product = array_merge($product, [
        'name' => $name,
        'category_id' => $categoryId,
        'price' => $price,
        'stock' => $stock,
        'description' => $description
    ]);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Edit Product</h1>

    <?php foreach ($errors as $error): ?>
        <div class="flash error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <?php if (!empty($product['image'])): ?>
        <p>Current Image:</p>
        <img class="thumbnail"
             src="uploads/<?= htmlspecialchars($product['image']) ?>"
             alt="Current product image">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Product Name</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($product['name']) ?>">

        <label>Category</label>
        <select name="category_id">
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"
                    <?= $product['category_id'] == $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Price</label>
        <input type="number" name="price" step="0.01"
               value="<?= htmlspecialchars((string)$product['price']) ?>">

        <label>Stock</label>
        <input type="number" name="stock"
               value="<?= htmlspecialchars((string)$product['stock']) ?>">

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

        <label>Replace Image (Optional)</label>
        <input type="file" name="image"
               accept=".jpg,.jpeg,.png,.gif,.webp">

        <button type="submit">Update Product</button>

    </form>

    <a href="index.php">Back to Products</a>

</div>

</body>
</html>
