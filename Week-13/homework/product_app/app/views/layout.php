<?php

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Product App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <div class="nav-container">
        <a class="brand" href="index.php?route=products">
            Product Management
        </a>

        <nav>
            <a href="index.php?route=products">Products</a>
            <a href="index.php?route=categories">Categories</a>
        </nav>
    </div>
</header>

<main class="container">

    <?php if ($flash): ?>
        <div class="flash success">
            <?= htmlspecialchars($flash) ?>
        </div>
    <?php endif; ?>

    <?php require $view; ?>

</main>

<footer class="footer">
    INS3064 - Product Management System
</footer>

</body>
</html>
