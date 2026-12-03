
<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

session_start();

if (!isset($_SESSION["survey_responses"])) {
    $_SESSION["survey_responses"] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $rating = $_POST["rating"] ?? "";
    $feedback = trim($_POST["feedback"] ?? "");

    if ($name != "" && in_array($rating, ["Excellent", "Good", "Average", "Poor"])) {
        $_SESSION["survey_responses"][] = [
            "name" => $name,
            "rating" => $rating,
            "feedback" => $feedback
        ];
    }
}

$responses = $_SESSION["survey_responses"];
$totalResponses = count($responses);

$ratingCounts = [
    "Excellent" => 0,
    "Good" => 0,
    "Average" => 0,
    "Poor" => 0
];

foreach ($responses as $response) {
    $ratingCounts[$response["rating"]]++;
}

if (isset($_GET["reset"])) {
    $_SESSION["survey_responses"] = [];
    header("Location: summary.php");
    exit;
}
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
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1, h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #999;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        tr:nth-child(even) {
            background: #eee;
        }

        .total {
            background: #dbeafe;
            padding: 15px;
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #dc2626;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Survey Summary</h1>

    <div class="total">
        Total responses: <?php echo $totalResponses; ?>
    </div>

    <h2>Rating Statistics</h2>

    <table>
        <tr>
            <th>Rating</th>
            <th>Number of Responses</th>
        </tr>

        <?php foreach ($ratingCounts as $rating => $count): ?>
            <tr>
                <td><?php echo htmlspecialchars($rating); ?></td>
                <td><?php echo $count; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>All Survey Responses</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Rating</th>
            <th>Feedback</th>
        </tr>

        <?php if (empty($responses)): ?>
            <tr>
                <td colspan="3">No survey responses yet.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($responses as $response): ?>
                <tr>
                    <td><?php echo htmlspecialchars($response["name"]); ?></td>
                    <td><?php echo htmlspecialchars($response["rating"]); ?></td>
                    <td><?php echo htmlspecialchars($response["feedback"]); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <a href="summary.php?reset=1"
       onclick="return confirm('Are you sure you want to clear all responses?');">
        Reset Responses
    </a>
</div>

</body>
</html>
