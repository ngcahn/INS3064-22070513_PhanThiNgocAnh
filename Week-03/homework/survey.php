
<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

session_start();

if (!isset($_SESSION["user"])) {
    header("Location: register.php");
    exit;
}

$errors = [];
$interests = [];
$rating = "";
$comments = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $interests = $_POST["interests"] ?? [];
    $rating = $_POST["rating"] ?? "";
    $comments = trim($_POST["comments"] ?? "");

    if (!is_array($interests)) {
        $interests = [];
        $errors[] = "Invalid interests selection.";
    }

    $allowedInterests = ["Technology", "Sports", "Music", "Travel"];

    foreach ($interests as $interest) {
        if (!in_array($interest, $allowedInterests)) {
            $errors[] = "Invalid interest selected.";
            break;
        }
    }

    if (!in_array($rating, ["Excellent", "Good", "Average", "Poor"])) {
        $errors[] = "Please select a valid rating.";
    }

    if (empty($errors)) {
        $_SESSION["survey"] = [
            "interests" => $interests,
            "rating" => $rating,
            "comments" => $comments
        ];

        header("Location: summary.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Survey</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .container {
            max-width: 500px;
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

        select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        .option {
            margin: 8px 0;
        }

        .option label {
            display: inline;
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

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Student Survey</h1>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION["user"]["name"]); ?>!</p>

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
        <label>Interests</label>

        <?php foreach (["Technology", "Sports", "Music", "Travel"] as $interest): ?>
            <div class="option">
                <input type="checkbox"
                       name="interests[]"
                       value="<?php echo $interest; ?>"
                       id="<?php echo strtolower($interest); ?>"
                       <?php if (in_array($interest, $interests)) echo "checked"; ?>>

                <label for="<?php echo strtolower($interest); ?>">
                    <?php echo $interest; ?>
                </label>
            </div>
        <?php endforeach; ?>

        <label>Overall Rating</label>
        <select name="rating" required>
            <option value="">Select rating</option>

            <?php foreach (["Excellent", "Good", "Average", "Poor"] as $option): ?>
                <option value="<?php echo $option; ?>"
                    <?php if ($rating == $option) echo "selected"; ?>>
                    <?php echo $option; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Comments</label>
        <textarea name="comments" rows="4"><?php echo htmlspecialchars($comments); ?></textarea>

        <button type="submit">Submit Survey</button>
    </form>
</div>

</body>
</html>
