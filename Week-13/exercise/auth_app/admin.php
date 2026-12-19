
<?php

require_once 'config.php';

requireAdmin();

$pageTitle = 'Admin Panel';

$stmt = $pdo->query("
    SELECT id, username, email, role, created_at
    FROM users
    ORDER BY id ASC
");

$users = $stmt->fetchAll();

require 'includes/header.php';

?>

<div class="dashboard">
    <h2>Admin Panel</h2>

    <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</p>

    <p>You have administrator privileges.</p>

    <h3>User Management</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created At</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="button">Back to Dashboard</a>
</div>

<?php require 'includes/footer.php'; ?>
