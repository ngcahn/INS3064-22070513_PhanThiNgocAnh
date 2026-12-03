
<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

session_start();

$validUsername = "student";
$validPassword = "123456";

$username = "";
$error = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } elseif ($username === $validUsername && $password === $validPassword) {
        $_SESSION["username"] = $username;
        $success = true;
    } else {
        $error = "Invalid username or password.";
    }
}

if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .container {
            max-width: 400px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 8px;
        }

        h1 {
            text-align: center;
        }

        input, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Student Login</h1>

    <?php if (isset($_SESSION["username"])): ?>
        <div class="success">
            <h3>Login successful!</h3>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>
            <a href="login.php?logout=1">Logout</a>
        </div>

    <?php else: ?>

        <?php if ($error != ""): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <label>Username</label>
            <input type="text" name="username"
                   value="<?php echo htmlspecialchars($username); ?>"
                   required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p><strong>Test account:</strong></p>
        <p>Username: student</p>
        <p>Password: 123456</p>

    <?php endif; ?>
</div>

</body>
</html>
