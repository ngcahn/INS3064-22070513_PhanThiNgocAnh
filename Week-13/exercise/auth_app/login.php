
<?php

require_once 'config.php';

$errors = [];
$identity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['remember_me']);

    $stmt = $pdo->prepare("
        SELECT * FROM users
        WHERE username = ? OR email = ?
        LIMIT 1
    ");

    $stmt->execute([$identity, $identity]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($rememberMe) {
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);

            $stmt = $pdo->prepare("
                INSERT INTO remember_tokens
                (user_id, token_hash, expires_at)
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 DAY))
            ");

            $stmt->execute([$user['id'], $tokenHash]);

            setcookie('remember_me', $token, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        } else {
            $stmt = $pdo->prepare("
                DELETE FROM remember_tokens WHERE user_id = ?
            ");

            $stmt->execute([$user['id']]);

            setcookie('remember_me', '', [
                'expires' => time() - 3600,
                'path' => '/'
            ]);
        }

        header('Location: dashboard.php');
        exit;
    }

    $errors[] = 'Invalid username/email or password.';
}

$pageTitle = 'Login';
require 'includes/header.php';

?>

<div class="auth-container">
    <h2>Login</h2>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="success">
            <?= htmlspecialchars($_SESSION['flash']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Username or Email</label>
        <input
            type="text"
            name="identity"
            value="<?= htmlspecialchars($identity) ?>"
            required
        >

        <label>Password</label>
        <input type="password" name="password" required>

        <label>
            <input type="checkbox" name="remember_me" value="1">
            Remember Me
        </label>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>
</div>

<?php require 'includes/footer.php'; ?>
