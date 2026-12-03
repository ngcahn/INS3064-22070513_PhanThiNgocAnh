
<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

$fullName = "";
$email = "";
$password = "";
$confirmPassword = "";
$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    if (empty($fullName)) {
        $errors[] = "Full name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must contain at least 6 characters.";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $success = true;
        $password = "";
        $confirmPassword = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Student Registration</h1>

    <?php if ($success): ?>
        <div class="success">
            <h3>Registration successful!</h3>
            <p>Welcome, <?php echo htmlspecialchars($fullName); ?>.</p>
            <p>Email: <?php echo htmlspecialchars($email); ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Full Name</label>
        <input type="text" name="fullName"
               value="<?php echo htmlspecialchars($fullName); ?>" required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?php echo htmlspecialchars($email); ?>" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirmPassword" required>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
