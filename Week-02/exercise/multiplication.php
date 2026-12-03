<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #294b78;
        }

        .container {
            max-width: 900px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .table-box {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        p {
            margin: 6px 0;
            text-align: center;
        }

        @media (max-width: 700px) {
            .container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

<h1>Multiplication Tables (2–9)</h1>

<div class="container">

    <?php for ($i = 2; $i <= 9; $i++): ?>

        <div class="table-box">
            <h2>Table of <?php echo $i; ?></h2>

            <?php for ($j = 1; $j <= 10; $j++): ?>

                <p>
                    <?php
                    echo "$i × $j = " . ($i * $j);
                    ?>
                </p>

            <?php endfor; ?>
        </div>

    <?php endfor; ?>

</div>

</body>
</html>
