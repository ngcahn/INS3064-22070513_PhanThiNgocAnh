
<?php

require_once 'config.php';

requireLogin();

$pageTitle = 'Dashboard';

require 'includes/header.php';

?>

<div class="dashboard">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>

    <p>You have successfully logged in.</p>

    <p>
        Your role:
        <strong><?= htmlspecialchars($_SESSION['role']) ?></strong>
    </p>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="admin.php" class="button">Admin Panel</a>
    <?php endif; ?>

    <a href="logout.php" class="button">Logout</a>
</div>

<?php require 'includes/footer.php'; ?>
