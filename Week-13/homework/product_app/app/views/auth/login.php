<div class="auth-card">
    <h2>Login</h2>

    <?php if (!empty($errors)): ?>
        <div class="flash error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?route=login">
        <div class="form-group">
            <label>Username or Email</label>
            <input
                type="text"
                name="identity"
                value="<?= htmlspecialchars($identity ?? '') ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                required
            >
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="remember_me" value="1">
                Remember me
            </label>
        </div>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="index.php?route=register">Register here</a>
    </p>
</div>
