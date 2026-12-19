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
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?route=products">Products</a>
                <a href="index.php?route=categories">Categories</a>
                <a href="index.php?route=profile">My Profile</a>
                <a href="index.php?route=change-password">Change Password</a>
                <form
                    method="POST"
                    action="index.php?route=logout"
                    class="logout-form"
                >
                    <button type="submit">Logout</button>
                </form>
            <?php else: ?>
                <a href="index.php?route=login">Login</a>
                <a href="index.php?route=register">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">

    <?php if ($flash): ?>
        <?php
        $flashMessage = is_array($flash)
            ? $flash['message']
            : $flash;

        $flashType = is_array($flash)
            ? ($flash['type'] ?? 'success')
            : 'success';
        ?>

        <div class="flash <?= htmlspecialchars($flashType) ?>">
            <?= htmlspecialchars($flashMessage) ?>
        </div>
    <?php endif; ?>

    <?php require $view; ?>

</main>

<footer class="footer">
    INS3064 - Product Management System
</footer>

</body>
</html>
