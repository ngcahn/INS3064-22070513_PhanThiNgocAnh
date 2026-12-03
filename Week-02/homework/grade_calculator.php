
<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

$students = [
    ["name" => "Nguyen An", "scores" => [0, 0, 0, 0]],
    ["name" => "Tran Binh", "scores" => [100, 100, 100, 100]],
    ["name" => "Le Chi", "scores" => [80, 80, 80, 80]],
    ["name" => "Pham Dung", "scores" => [75, 85, 90, 80]],
    ["name" => "Hoang Giang", "scores" => [65, 70, 72, 68]],
    ["name" => "Vu Ha", "scores" => [92, 88, 95, 90]]
];

function calculateAverage($scores) {
    $total = 0;

    foreach ($scores as $score) {
        $total += $score;
    }

    return round($total / count($scores), 1);
}

function assignGrade($average) {
    if ($average >= 90) {
        return "A";
    } elseif ($average >= 80) {
        return "B";
    } elseif ($average >= 70) {
        return "C";
    } elseif ($average >= 60) {
        return "D";
    } else {
        return "F";
    }
}

function getGradeColor($grade) {
    if ($grade == "A") {
        return "green";
    } elseif ($grade == "F") {
        return "red";
    } else {
        return "black";
    }
}

foreach ($students as $key => $student) {
    $scores = $student["scores"];

    $students[$key]["average"] = calculateAverage($scores);
    $students[$key]["highest"] = max($scores);
    $students[$key]["lowest"] = min($scores);
    $students[$key]["grade"] = assignGrade($students[$key]["average"]);
}

usort($students, function ($a, $b) {
    return $b["average"] <=> $a["average"];
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f4f4;
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #999;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #eeeeee;
        }

        .grade {
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>Student Grade Calculator</h1>

<table>
    <tr>
        <th>Rank</th>
        <th>Name</th>
        <th>Scores</th>
        <th>Average</th>
        <th>Highest</th>
        <th>Lowest</th>
        <th>Grade</th>
    </tr>

    <?php foreach ($students as $index => $student): ?>
        <tr>
            <td><?php echo $index + 1; ?></td>
            <td><?php echo htmlspecialchars($student["name"]); ?></td>
            <td>
                <?php
                for ($i = 0; $i < count($student["scores"]); $i++) {
                    echo $student["scores"][$i];
                    if ($i < count($student["scores"]) - 1) {
                        echo ", ";
                    }
                }
                ?>
            </td>
            <td><?php echo number_format($student["average"], 1); ?></td>
            <td><?php echo $student["highest"]; ?></td>
            <td><?php echo $student["lowest"]; ?></td>
            <td class="grade" style="color: <?php echo getGradeColor($student["grade"]); ?>">
                <?php echo $student["grade"]; ?>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
