<div class="form-container">
    <h2>My Profile</h2>

    <?php if (!empty($errors)): ?>
        <div class="flash error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <p>
        <strong>Username:</strong>
        <?= htmlspecialchars($user['username']) ?>
    </p>

    <p>
        <strong>Registration Date:</strong>
        <?= htmlspecialchars($user['created_at']) ?>
    </p>

    <form method="POST" action="index.php?route=profile">
        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars(
                    $_POST['email'] ?? $user['email']
                ) ?>"
                required
            >
        </div>

        <button type="submit">Update Email</button>
    </form>

    <p>
        <a href="index.php?route=password">Change Password</a>
    </p>
</div>
