
<?php
// INS3064 Week 09 Exercise
// Student: Phan Thi Ngoc Anh
// Student ID: 22070513

// ==========================================
// EXERCISE B: CUSTOM EXCEPTIONS
// ==========================================

class ValidationException extends Exception
{
    private $errors;

    public function __construct($errors, $message = "Validation failed")
    {
        parent::__construct($message);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

class DatabaseException extends Exception
{
    private $query;

    public function __construct($message, $query)
    {
        parent::__construct($message);
        $this->query = $query;
    }

    public function getQuery(): string
    {
        return $this->query;
    }
}

class UserRegistrationController
{
    public function validateUser($username, $email, $password, $confirmPassword)
    {
        $errors = [];

        if (empty($username)) {
            $errors[] = "Username is required.";
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "A valid email address is required.";
        }

        if (strlen($password) < 8) {
            $errors[] = "Password must contain at least 8 characters.";
        }

        if ($password !== $confirmPassword) {
            $errors[] = "Passwords do not match.";
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }

        if (strtolower($username) === 'admin') {
            throw new ValidationException(
                ["This username is already taken."]
            );
        }

        if (strpos($username, 'error_') === 0) {
            throw new DatabaseException(
                "A simulated database error occurred.",
                "INSERT INTO users (username, email) VALUES (...)"
            );
        }

        return true;
    }

    public function registerUser($username, $email, $password, $confirmPassword)
    {
        $this->validateUser(
            $username,
            $email,
            $password,
            $confirmPassword
        );

        return "Registration successful! Welcome " . $username;
    }
}


// ==========================================
// EXERCISE C: ERROR LOGGER (BONUS)
// ==========================================

class ErrorLogger
{
    private $logs = [];

    public function log($level, $message)
    {
        $this->logs[] = [
            'time' => date('Y-m-d H:i:s'),
            'level' => strtoupper($level),
            'message' => $message
        ];
    }

    public function getLastLogs($limit = 5): array
    {
        return array_slice($this->logs, -$limit);
    }
}


// ==========================================
// EXERCISE A: SAFE FORM PROCESSING
// ==========================================

$controller = new UserRegistrationController();
$logger = new ErrorLogger();

$success = "";
$error = "";
$validationErrors = [];

$username = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $logger->log('INFO', 'Registration processing started.');

    try {
        $logger->log('INFO', 'Validating registration information.');

        $success = $controller->registerUser(
            $username,
            $email,
            $password,
            $confirmPassword
        );

        $logger->log('INFO', 'Registration completed successfully.');

        $username = "";
        $email = "";

    } catch (ValidationException $e) {
        $validationErrors = $e->getErrors();
        $error = $e->getMessage();

        $logger->log('WARNING', 'Validation failed.');

    } catch (DatabaseException $e) {
        $error = $e->getMessage();

        $logger->log('ERROR', 'Database error: ' . $e->getQuery());

    } catch (Exception $e) {
        $error = "An unexpected error occurred.";

        $logger->log('ERROR', $e->getMessage());

    } finally {
        $logger->log('INFO', 'Processing attempt completed.');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 09 - Error Handling</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1, h2 {
            color: #263445;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            margin-bottom: 15px;
        }

        .logs {
            background: #f1f5f9;
            padding: 15px;
            margin-top: 25px;
            border-radius: 6px;
            overflow-wrap: anywhere;
        }

        li {
            margin-bottom: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>User Registration</h1>
    <p>Week 09 - Error Handling and Debugging</p>

    <?php if ($success): ?>
        <div class="success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error">
            <strong><?php echo htmlspecialchars($error); ?></strong>

            <?php if (!empty($validationErrors)): ?>
                <ul>
                    <?php foreach ($validationErrors as $message): ?>
                        <li><?php echo htmlspecialchars($message); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input
            type="text"
            name="username"
            value="<?php echo htmlspecialchars($username); ?>"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($email); ?>"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            required
        >

        <label>Confirm Password</label>
        <input
            type="password"
            name="confirm_password"
            required
        >

        <button type="submit">Register</button>

    </form>

    <div class="logs">
        <h2>Last 5 Log Entries</h2>

        <?php
        $lastLogs = $logger->getLastLogs(5);
        ?>

        <?php if (empty($lastLogs)): ?>
            <p>No log entries yet.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($lastLogs as $log): ?>
                    <li>
                        <strong>
                            <?php echo htmlspecialchars($log['level']); ?>
                        </strong>
                        -
                        <?php echo htmlspecialchars($log['time']); ?>
                        -
                        <?php echo htmlspecialchars($log['message']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
