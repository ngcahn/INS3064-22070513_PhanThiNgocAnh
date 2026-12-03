<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

function isPrime($n) {
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }

    return true;
}

$primes = [];

for ($number = 1; $number <= 100; $number++) {
    if (isPrime($number)) {
        $primes[] = $number;
    }
}

function isTwinPrime($number, $primes) {
    return in_array($number - 2, $primes) ||
           in_array($number + 2, $primes);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        h1, .count {
            text-align: center;
            color: #294b78;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-top: 25px;
        }

        .number {
            padding: 15px;
            text-align: center;
            background: #e8f0fb;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
        }

        .twin {
            background: #ffe1e1;
            color: #d62828;
        }

        .note {
            text-align: center;
            color: #666;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Prime Numbers from 1 to 100</h1>

    <p class="count">
        Total prime numbers: <?php echo count($primes); ?>
    </p>

    <div class="grid">
        <?php foreach ($primes as $prime): ?>
            <div class="number <?php echo isTwinPrime($prime, $primes) ? 'twin' : ''; ?>">
                <?php echo $prime; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <p class="note">
        Red numbers belong to twin prime pairs.
    </p>
</div>

</body>
</html>
