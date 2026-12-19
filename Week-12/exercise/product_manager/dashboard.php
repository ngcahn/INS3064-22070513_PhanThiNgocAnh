<?php

require_once 'config.php';

$totalProducts = $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

$totalValue = $pdo->query(
    "SELECT COALESCE(SUM(price * stock), 0) FROM products"
)->fetchColumn();

$averagePrice = $pdo->query(
    "SELECT COALESCE(AVG(price), 0) FROM products"
)->fetchColumn();

$lowStockCount = $pdo->query(
    "SELECT COUNT(*) FROM products WHERE stock < 10"
)->fetchColumn();

$categoryStats = $pdo->query("
    SELECT c.name, COUNT(p.id) AS total
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    GROUP BY c.id, c.name
")->fetchAll();

$lowStockProducts = $pdo->query("
    SELECT name, stock
    FROM products
    WHERE stock < 10
    ORDER BY stock ASC
")->fetchAll();

$mostExpensive = $pdo->query("
    SELECT name, price
    FROM products
    ORDER BY price DESC
    LIMIT 1
")->fetch();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Product Dashboard</h1>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Products</h3>
            <p><?= $totalProducts ?></p>
        </div>

        <div class="stat-card">
            <h3>Inventory Value</h3>
            <p><?= number_format((float)$totalValue, 0) ?></p>
        </div>

        <div class="stat-card">
            <h3>Average Price</h3>
            <p><?= number_format((float)$averagePrice, 2) ?></p>
        </div>

        <div class="stat-card">
            <h3>Low Stock</h3>
            <p><?= $lowStockCount ?></p>
        </div>
    </div>

    <h2>Products per Category</h2>

    <table>
        <tr>
            <th>Category</th>
            <th>Total Products</th>
        </tr>

        <?php foreach ($categoryStats as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['total'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Low Stock Alert</h2>

    <table>
        <tr>
            <th>Product</th>
            <th>Stock</th>
        </tr>

        <?php foreach ($lowStockProducts as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['stock'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Most Expensive Product</h2>

    <?php if ($mostExpensive): ?>
        <p>
            <?= htmlspecialchars($mostExpensive['name']) ?> -
            <?= number_format((float)$mostExpensive['price'], 2) ?>
        </p>
    <?php endif; ?>

    <a href="index.php">Back to Products</a>

</div>

</body>
</html>
