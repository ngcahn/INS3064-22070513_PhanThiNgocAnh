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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    setFlash('Product deleted successfully.');

    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Delete Product</h1>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($product['name']) ?></strong>?
    </p>

    <form method="POST">
        <button type="submit" class="danger">
            Confirm Delete
        </button>
    </form>

    <a href="index.php">Cancel</a>

</div>

</body>
</html>
