<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="index.php?route=update">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">

        <label>Product Name:</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($product['name']) ?>">

        <br><br>

        <label>Price:</label>
        <input type="number" name="price" step="0.01"
               value="<?= htmlspecialchars($product['price']) ?>">

        <br><br>

        <button type="submit">Update Product</button>
    </form>

    <a href="index.php">Back</a>
</body>
</html>
