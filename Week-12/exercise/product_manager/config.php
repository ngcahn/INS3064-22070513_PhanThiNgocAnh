<?php

$host = 'localhost';
$dbname = 'product_manager_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo->exec("USE `$dbname`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            category_id INT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            description TEXT,
            image VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id)
        )
    ");

    $categoryCount = (int) $pdo->query(
        "SELECT COUNT(*) FROM categories"
    )->fetchColumn();

    if ($categoryCount === 0) {
        $pdo->exec("
            INSERT INTO categories (name) VALUES
            ('Electronics'),
            ('Books'),
            ('Clothing'),
            ('Accessories')
        ");
    }

    $productCount = (int) $pdo->query(
        "SELECT COUNT(*) FROM products"
    )->fetchColumn();

    if ($productCount === 0) {
        $pdo->exec("
            INSERT INTO products
            (name, category_id, price, stock, description)
            VALUES
            ('Laptop', 1, 15000000, 15, 'Personal laptop'),
            ('PHP Programming', 2, 180000, 20, 'PHP learning book'),
            ('T-shirt', 3, 250000, 30, 'Casual T-shirt'),
            ('Wireless Mouse', 4, 350000, 8, 'Wireless computer mouse'),
            ('Headphones', 1, 1200000, 5, 'Bluetooth headphones')
        ");
    }

} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function setFlash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function displayFlash(): void
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];

        echo '<div class="flash ' .
            htmlspecialchars($flash['type']) . '">';
        echo htmlspecialchars($flash['message']);
        echo '</div>';

        unset($_SESSION['flash']);
    }
}
function uploadProductImage(): ?string
{
    if (
        !isset($_FILES['image']) ||
        $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }

    if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Image must not exceed 2 MB.');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['image']['tmp_name']);

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPEG, PNG, GIF and WebP images are allowed.');
    }

    $extension = strtolower(
        pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION)
    );

    $extensionMap = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp'
    ];

    if (
        !isset($extensionMap[$extension]) ||
        $extensionMap[$extension] !== $mime
    ) {
        throw new RuntimeException('Image extension does not match its file type.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $directory = __DIR__ . '/uploads/';

    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    if (!move_uploaded_file(
        $_FILES['image']['tmp_name'],
        $directory . $filename
    )) {
        throw new RuntimeException('Could not save uploaded image.');
    }

    return $filename;
}
