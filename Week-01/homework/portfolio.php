<?php
/*
 * Student: Phan Thi Ngoc Anh
 * Student ID: 22070513
 * Course: INS306402
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Personal information
$fullName = "Phan Thi Ngoc Anh";
$studentId = "22070513";
$major = "Management Information Systems";
$university = "VNU International School";
$className = "INS306402";

$bio = "I am a Management Information Systems student at VNU International School. I am interested in information technology and web development. I enjoy learning new skills and applying technology to solve practical problems.";

// Education history
$education = [
    [
        "period" => "2022 - Present",
        "school" => "VNU International School",
        "degree" => "Bachelor's Degree in Management Information Systems"
    ],
    [
        "period" => "Before 2022",
        "school" => "High School in Vinh Phuc",
        "degree" => "High School Education"
    ]
];

// Technical skills
$skills = [
    ["name" => "HTML", "level" => "Beginner"],
    ["name" => "CSS", "level" => "Beginner"],
    ["name" => "PHP", "level" => "Beginner"],
    ["name" => "MySQL", "level" => "Beginner"],
    ["name" => "Microsoft Excel", "level" => "Intermediate"]
];

// Hobbies and interests
$hobbies = [
    "Playing football",
    "Learning about technology",
    "Exploring web development"
];

// Create a dynamic introduction using string concatenation
$introduction = "Hello! My name is " . $fullName . 
                ". I am studying " . $major . 
                " at " . $university . ".";

// Escape output to display safely in HTML
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Portfolio</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f3f4f8;
            color: #333;
            line-height: 1.6;
        }

        header {
            background-color: #243b64;
            color: white;
            text-align: center;
            padding: 40px 20px;
        }

        header h1 {
            margin: 0;
            font-size: 32px;
        }

        header p {
            margin: 8px 0 0;
            color: #dce6f5;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .profile {
            text-align: center;
            margin-bottom: 25px;
        }

        .avatar {
            width: 120px;
            height: 120px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background-color: #dce6f5;
            color: #243b64;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 42px;
            font-weight: bold;
            border: 4px solid white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .card {
            background-color: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        h2 {
            color: #243b64;
            margin-top: 0;
            border-bottom: 2px solid #e5eaf2;
            padding-bottom: 10px;
        }

        .info p {
            margin: 8px 0;
        }

        .education-item {
            border-left: 3px solid #4b78b8;
            padding-left: 15px;
            margin-bottom: 18px;
        }

        .education-item:last-child {
            margin-bottom: 0;
        }

        .period {
            color: #6681a5;
            font-size: 14px;
            font-weight: bold;
        }

        .skills {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }

        .skill {
            background-color: #eef3fa;
            padding: 14px;
            border-radius: 8px;
        }

        .skill-name {
            font-weight: bold;
            color: #243b64;
        }

        .skill-level {
            display: block;
            color: #666;
            font-size: 14px;
            margin-top: 4px;
        }

        .hobbies {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 0;
            list-style: none;
        }

        .hobbies li {
            background-color: #eef3fa;
            color: #243b64;
            padding: 8px 14px;
            border-radius: 20px;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            header h1 {
                font-size: 26px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>My Personal Portfolio</h1>
        <p>Management Information Systems Student</p>
    </header>

    <main class="container">

        <section class="profile">
            <div class="avatar">NA</div>
            <h2><?php echo e($fullName); ?></h2>
            <p><?php echo e($major); ?></p>
        </section>

        <section class="card info">
            <h2>About Me</h2>

            <p><?php echo e($introduction); ?></p>
            <p><?php echo e($bio); ?></p>

            <p>
                <strong>Student ID:</strong>
                <?php echo e($studentId); ?>
            </p>

            <p>
                <strong>Class:</strong>
                <?php echo e($className); ?>
            </p>
        </section>

        <section class="card">
            <h2>Education</h2>

            <?php foreach ($education as $item): ?>
                <div class="education-item">
                    <span class="period">
                        <?php echo e($item["period"]); ?>
                    </span>

                    <h3><?php echo e($item["school"]); ?></h3>

                    <p><?php echo e($item["degree"]); ?></p>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="card">
            <h2>Technical Skills</h2>

            <div class="skills">
                <?php foreach ($skills as $skill): ?>
                    <div class="skill">
                        <span class="skill-name">
                            <?php echo e($skill["name"]); ?>
                        </span>

                        <span class="skill-level">
                            <?php echo e($skill["level"]); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="card">
            <h2>Hobbies and Interests</h2>

            <ul class="hobbies">
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?php echo e($hobby); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

    </main>

    <footer>
        <p>
            Last updated:
            <?php echo date("d M Y, H:i"); ?>
        </p>

        <p>
            &copy; <?php echo date("Y"); ?>
            <?php echo e($fullName); ?>
        </p>
    </footer>

</body>
</html>
