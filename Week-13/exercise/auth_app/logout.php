<?php

require_once 'config.php';

// Remove the remember token from the database
if (isset($_COOKIE['remember_me'])) {
    $tokenHash = hash('sha256', $_COOKIE['remember_me']);

    $stmt = $pdo->prepare("
        DELETE FROM remember_tokens
        WHERE token_hash = ?
    ");

    $stmt->execute([$tokenHash]);
}

// Clear Remember Me cookie
setcookie('remember_me', '', [
    'expires' => time() - 3600,
    'path' => '/INS3064-22070513/Week-13/exercise/auth_app/',
    'httponly' => true,
    'samesite' => 'Lax'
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
