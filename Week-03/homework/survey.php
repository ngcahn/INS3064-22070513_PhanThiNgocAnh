
<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

$name = "";
$age = "";
$gender = "";
$interests = [];
$rating = "";
$comments = "";
$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $age = $_POST["age"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $interests = $_POST["interests"] ?? [];
    $rating = $_POST["rating"] ?? "";
    $comments = trim($_POST["comments"] ?? "");

    if ($name == "") {
        $errors[] = "Name is required.";
    }

    if (!filter_var($age, FILTER_VALIDATE_INT) || $age < 1 || $age > 120) {
        $errors[] = "Please enter a valid age.";
    }

    if (!in_array($gender, ["Male", "Female", "Other"])) {
        $errors[] = "Please select a gender.";
    }

    if (empty($interests) || !is_array($interests)) {
        $errors[] = "Please select at least one interest.";
    }

    if (!in_array($rating, ["Excellent", "Good", "Average", "Poor"])) {
        $errors[] = "Please select a rating.";
    }

    if (empty($errors)) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        input[type="text"],
        input[type="number"],
        select,
        textarea {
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
    <h1>Student Survey</h1>

    <?php if ($success): ?>
        <div class="success">
            <h3>Survey submitted successfully!</h3>
            <p>Name: <?php echo htmlspecialchars($name); ?></p>
            <p>Age: <?php echo htmlspecialchars($age); ?></p>
            <p>Gender: <?php echo htmlspecialchars($gender); ?></p>
            <p>Interests: <?php echo htmlspecialchars(implode(", ", $interests)); ?></p>
            <p>Rating: <?php echo htmlspecialchars($rating); ?></p>
            <p>Comments: <?php echo htmlspecialchars($comments); ?></p>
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
        <label>Name</label>
        <input type="text" name="name"
               value="<?php echo htmlspecialchars($name); ?>" required>

        <label>Age</label>
        <input type="number" name="age" min="1" max="120"
               value="<?php echo htmlspecialchars($age); ?>" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select gender</option>
            <?php foreach (["Male", "Female", "Other"] as $option): ?>
                <option value="<?php echo $option; ?>"
                    <?php if ($gender == $option) echo "selected"; ?>>
                    <?php echo $option; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Interests</label>
        <?php foreach (["Technology", "Sports", "Music", "Travel"] as $interest): ?>
            <div class="option">
                <input type="checkbox" name="interests[]"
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
