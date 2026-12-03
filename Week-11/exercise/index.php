
<?php

require_once 'Model.php';
require_once 'ProductModel.php';

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=product_model_db;charset=utf8mb4',
        'root',
        ''
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $productModel = new ProductModel($pdo);

    $products = $productModel->all();

} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Model Exercise</title>
</head>
<body>

    <h1>Product List</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
        </tr>

        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= htmlspecialchars((string)$product['id']) ?></td>
                <td><?= htmlspecialchars($product['name']) ?></td>
                <td><?= number_format((float)$product['price']) ?> VND</td>
                <td><?= htmlspecialchars((string)$product['stock']) ?></td>
            </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
