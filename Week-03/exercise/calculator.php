
<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

$num1 = "";
$num2 = "";
$operator = "+";
$result = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"] ?? "";
    $num2 = $_POST["num2"] ?? "";
    $operator = $_POST["operator"] ?? "+";

    if (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Please enter valid numbers.";
    } else {
        $a = (float)$num1;
        $b = (float)$num2;

        switch ($operator) {
            case "+":
                $result = $a + $b;
                break;
            case "-":
                $result = $a - $b;
                break;
            case "*":
                $result = $a * $b;
                break;
            case "/":
                if ($b == 0) {
                    $error = "Cannot divide by zero.";
                } else {
                    $result = $a / $b;
                }
                break;
            default:
                $error = "Invalid operator.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Calculator</title>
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

        input, select, button {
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

        .result {
            background: #d1fae5;
            padding: 12px;
            margin-top: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Simple Calculator</h1>

    <form method="post" action="">
        <input type="number" step="any" name="num1"
               placeholder="Enter first number"
               value="<?php echo htmlspecialchars($num1); ?>" required>

        <select name="operator">
            <option value="+" <?php if ($operator == "+") echo "selected"; ?>>Addition (+)</option>
            <option value="-" <?php if ($operator == "-") echo "selected"; ?>>Subtraction (-)</option>
            <option value="*" <?php if ($operator == "*") echo "selected"; ?>>Multiplication (*)</option>
            <option value="/" <?php if ($operator == "/") echo "selected"; ?>>Division (/)</option>
        </select>

        <input type="number" step="any" name="num2"
               placeholder="Enter second number"
               value="<?php echo htmlspecialchars($num2); ?>" required>

        <button type="submit">Calculate</button>
    </form>

    <?php if ($error != ""): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php elseif ($result !== null): ?>
        <div class="result">
            <strong>Result: <?php echo $result; ?></strong>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
