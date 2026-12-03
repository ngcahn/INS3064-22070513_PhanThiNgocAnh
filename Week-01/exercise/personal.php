<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Date: 2026-12-03
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

$name = "Phan Thi Ngoc Anh";

$birthDate = new DateTime('2004-10-13');
$today = new DateTime();
$age = $today->diff($birthDate)->y;

$hobbies = [
    "Playing football"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
        }

        h2 {
            color: #555;
        }

        p, li {
            font-size: 16px;
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>My Personal Information</h1>

        <section>
            <h2>About Me</h2>

            <p>
                <strong>Name:</strong>
                <?php echo $name; ?>
            </p>

            <p>
                <strong>Age:</strong>
                <?php echo $age; ?> years old
            </p>

            <h2>My Hobbies</h2>

            <ul>
                <?php
                foreach ($hobbies as $hobby) {
                    echo "<li>$hobby</li>";
                }
                ?>
            </ul>

            <h2>Current Date and Time</h2>

            <p>
                <strong>Date:</strong>
                <?php echo date("d/m/Y"); ?>
            </p>

            <p>
                <strong>Time:</strong>
                <?php echo date("H:i:s"); ?>
            </p>
        </section>
    </div>
</body>
</html>
