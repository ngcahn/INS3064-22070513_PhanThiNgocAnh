<?php

require_once 'config.php';

$sql = "
    SELECT p.*, c.name AS category_name
    FROM products p
    INNER JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
";

$products = $pdo->query($sql)->fetchAll();

$totalProducts = count($products);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Product Manager</h1>

    <p>Total Products: <strong><?= $totalProducts ?></strong></p>

    <?php displayFlash(); ?>

    <div class="actions">
        <a class="btn" href="create.php">Add New Product</a>
        <a class="btn secondary" href="dashboard.php">Dashboard</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['id'] ?></td>

                <td>
                    <?php if (!empty($product['image'])): ?>
                        <img class="thumbnail"
                             src="uploads/<?= htmlspecialchars($product['image']) ?>"
                             alt="Product">
                    <?php else: ?>
                        No image
                    <?php endif; ?>
                </td>

                <td><?= htmlspecialchars($product['name']) ?></td>

                <td><?= htmlspecialchars($product['category_name']) ?></td>

                <td><?= number_format((float)$product['price'], 0) ?></td>

                <td><?= $product['stock'] ?></td>

                <td>
                    <a href="edit.php?id=<?= $product['id'] ?>">Edit</a>
                    |
                    <a href="delete.php?id=<?= $product['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</div>

</body>
</html>
