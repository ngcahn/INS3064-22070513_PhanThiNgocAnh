<div class="form-container">
    <h2>Change Password</h2>

    <?php if (!empty($errors)): ?>
        <div class="flash error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?route=password">
        <div class="form-group">
            <label>Current Password</label>
            <input
                type="password"
                name="current_password"
                required
            >
        </div>

        <div class="form-group">
            <label>New Password</label>
            <input
                type="password"
                name="new_password"
                minlength="8"
                required
            >
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <input
                type="password"
                name="confirm_password"
                minlength="8"
                required
            >
        </div>

        <button type="submit">Update Password</button>
    </form>

    <p>
        <a href="index.php?route=profile">Back to Profile</a>
    </p>
</div>
