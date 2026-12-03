<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

$height = 1.65;
$weight = 55;

$bmi = $weight / ($height * $height);
$bmi = round($bmi, 2);

if ($bmi < 18.5) {
    $category = "Underweight";
} elseif ($bmi < 25) {
    $category = "Normal weight";
} elseif ($bmi < 30) {
    $category = "Overweight";
} else {
    $category = "Obese";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            padding: 40px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px #ddd;
        }

        h1 {
            color: #294b78;
        }

        .result {
            font-size: 24px;
            color: #2563eb;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>BMI Calculator</h1>

    <p>Height: <?php echo $height; ?> m</p>
    <p>Weight: <?php echo $weight; ?> kg</p>

    <p class="result">
        BMI: <?php echo $bmi; ?>
    </p>

    <h2><?php echo $category; ?></h2>
</div>

</body>
</html>
