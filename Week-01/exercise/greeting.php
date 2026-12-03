<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Date: 2026-12-03
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

$hour = (int) date("G");

if ($hour >= 5 && $hour < 12) {
    $greeting = "Good Morning! ☀️";
} elseif ($hour >= 12 && $hour < 18) {
    $greeting = "Good Afternoon! 🌤️";
} elseif ($hour >= 18 && $hour < 22) {
    $greeting = "Good Evening! 🌅";
} else {
    $greeting = "Good Night! 🌙";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-based Greeting</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        .greeting {
            font-size: 28px;
            color: #2563eb;
            margin: 20px 0;
        }

        .time {
            color: #666;
            font-size: 18px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Welcome!</h1>

        <p class="greeting">
            <?php echo $greeting; ?>
        </p>

        <p class="time">
            Current hour: <?php echo date("H:i:s"); ?>
        </p>
    </div>
</body>
</html>
