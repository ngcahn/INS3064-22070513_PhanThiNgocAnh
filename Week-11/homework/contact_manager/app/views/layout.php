
<?php
$message = $_SESSION['message'] ?? '';
$messageType = $_SESSION['message_type'] ?? 'success';

unset($_SESSION['message'], $_SESSION['message_type']);

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Contact Manager') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Contact Manager</h1>
    </header>

    <main class="container">
        <?php if ($message): ?>
            <div class="alert <?= e($messageType) ?>">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer>
        <p>INS3064 - Contact Manager MVC</p>
    </footer>
</body>
</html>
