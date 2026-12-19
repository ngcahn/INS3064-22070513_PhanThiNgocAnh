
<?php

require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("
        DELETE FROM remember_tokens
        WHERE user_id = ?
    ");

    $stmt->execute([$_SESSION['user_id']]);
}

// Clear Remember Me cookie
setcookie('remember_me', '', [
    'expires' => time() - 3600,
    'path' => '/'
]);

// Clear session
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Lax'
    ]);
}

session_destroy();

header('Location: login.php');
exit;
