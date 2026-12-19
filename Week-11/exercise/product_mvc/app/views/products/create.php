<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>
    <h1>Add Product</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="POST" action="index.php?route=store">
        <label>Product Name:</label>
        <input type="text" name="name"
               value="<?= htmlspecialchars($data['name'] ?? '') ?>">

        <br><br>

        <label>Price:</label>
        <input type="number" name="price" step="0.01"
               value="<?= htmlspecialchars($data['price'] ?? '') ?>">

        <br><br>

        <button type="submit">Save Product</button>
    </form>

    <a href="index.php">Back</a>
</body>
</html>
