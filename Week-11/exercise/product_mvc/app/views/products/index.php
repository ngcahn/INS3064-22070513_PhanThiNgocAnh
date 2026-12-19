<!DOCTYPE html>
<html>
<head>
    <title>Product Manager</title>
</head>
<body>
    <h1>Product Manager</h1>

    <a href="index.php?route=create">Add Product</a>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= htmlspecialchars($product['id']) ?></td>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= number_format((float)$product['price'], 0) ?></td>
            <td>
                <a href="index.php?route=edit&id=<?= $product['id'] ?>">Edit</a>

                <form method="POST" action="index.php?route=delete" style="display:inline">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
