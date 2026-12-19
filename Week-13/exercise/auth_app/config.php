
<?php

session_start();

$host = 'localhost';
$dbname = 'ins3064_auth_db';
$dbUsername = 'root';
$dbPassword = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $dbUsername,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $pdo->exec(
        "CREATE DATABASE IF NOT EXISTS `$dbname`
         CHARACTER SET utf8mb4
         COLLATE utf8mb4_unicode_ci"
    );

    $pdo->exec("USE `$dbname`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(30) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('user', 'admin') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS remember_tokens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token_hash VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            FOREIGN KEY (user_id) REFERENCES users(id)
                ON DELETE CASCADE
        )
    ");

    $adminCheck = $pdo->prepare(
        "SELECT id FROM users WHERE username = ?"
    );
    $adminCheck->execute(['admin']);

    if (!$adminCheck->fetch()) {
        $adminPassword = password_hash(
            'admin123',
            PASSWORD_DEFAULT
        );

        $insertAdmin = $pdo->prepare("
            INSERT INTO users (username, email, password_hash, role)
            VALUES (?, ?, ?, ?)
        ");

        $insertAdmin->execute([
            'admin',
            'admin@example.com',
            $adminPassword,
            'admin'
        ]);
    }

    // Automatic login using Remember Me cookie
    if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
        $tokenHash = hash('sha256', $_COOKIE['remember_me']);

        $stmt = $pdo->prepare("
            SELECT users.id, users.username, users.role
            FROM remember_tokens
            INNER JOIN users ON remember_tokens.user_id = users.id
            WHERE remember_tokens.token_hash = ?
            AND remember_tokens.expires_at > NOW()
            LIMIT 1
        ");

        $stmt->execute([$tokenHash]);
        $user = $stmt->fetch();

        if ($user) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
        } else {
            setcookie('remember_me', '', [
                'expires' => time() - 3600,
                'path' => '/'
            ]);

            unset($_COOKIE['remember_me']);
        }
    }

} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}
function requireAdmin(): void
{
    requireLogin();

    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        exit('403 - Access Denied. Admin only.');
    }
}
