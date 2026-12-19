<div class="auth-card">
    <h2>Create an Account</h2>

    <?php if (!empty($errors)): ?>
        <div class="flash error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?route=register">
        <div class="form-group">
            <label>Username</label>
            <input
                type="text"
                name="username"
                value="<?= htmlspecialchars($old['username'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                minlength="8"
                required
            >
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input
                type="password"
                name="confirm_password"
                minlength="8"
                required
            >
        </div>

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="index.php?route=login">Login here</a>
    </p>
</div>
