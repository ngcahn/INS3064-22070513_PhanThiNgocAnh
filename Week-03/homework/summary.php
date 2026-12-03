
<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

session_start();

if (!isset($_SESSION["user"]) || !isset($_SESSION["survey"])) {
    header("Location: register.php");
    exit;
}

$user = $_SESSION["user"];
$survey = $_SESSION["survey"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Summary</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            color: #2563eb;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }

        .details {
            margin-top: 20px;
            line-height: 1.8;
        }

        .details p {
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="success">
        <h1>Thank You!</h1>
        <p>Your registration and survey have been submitted successfully.</p>
    </div>

    <div class="details">
        <h2>Registration Information</h2>

        <p><strong>Name:</strong>
            <?php echo htmlspecialchars($user["name"]); ?>
        </p>

        <p><strong>Email:</strong>
            <?php echo htmlspecialchars($user["email"]); ?>
        </p>

        <h2>Survey Results</h2>

        <p><strong>Interests:</strong>
            <?php echo htmlspecialchars(implode(", ", $survey["interests"])); ?>
        </p>

        <p><strong>Rating:</strong>
            <?php echo htmlspecialchars($survey["rating"]); ?>
        </p>

        <p><strong>Comments:</strong>
            <?php echo htmlspecialchars($survey["comments"]); ?>
        </p>
    </div>

    <a href="register.php">Register Another User</a>
</div>

</body>
</html>
