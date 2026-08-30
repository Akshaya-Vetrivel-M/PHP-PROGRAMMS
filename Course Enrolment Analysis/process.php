<?php

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Get input values
$webDevelopment = (int) ($_POST["web_development"] ?? 0);
$dataScience = (int) ($_POST["data_science"] ?? 0);
$cyberSecurity = (int) ($_POST["cyber_security"] ?? 0);
$cloudComputing = (int) ($_POST["cloud_computing"] ?? 0);
$artificialIntelligence = (int) ($_POST["artificial_intelligence"] ?? 0);

// Store course enrolment details in a multidimensional array
$courses = [
    "Web Development" => $webDevelopment,
    "Data Science" => $dataScience,
    "Cyber Security" => $cyberSecurity,
    "Cloud Computing" => $cloudComputing,
    "Artificial Intelligence" => $artificialIntelligence
];

// Calculate total enrolment
$totalStudents = array_sum($courses);

// Find the highest enrolment
$highestEnrolment = max($courses);

// Find the most popular course
$popularCourses = array_keys(
    $courses,
    $highestEnrolment,
    true
);

// Calculate number of courses
$totalCourses = count($courses);

// Calculate average enrolment
$averageEnrolment = $totalStudents / $totalCourses;

// Calculate percentage for each course
$coursePercentages = [];

foreach ($courses as $courseName => $studentCount) {

    if ($totalStudents > 0) {
        $percentage = ($studentCount / $totalStudents) * 100;
    } else {
        $percentage = 0;
    }

    $coursePercentages[$courseName] = $percentage;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Course Enrolment Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Course Enrolment Report</h1>

            <!-- Summary Cards -->

            <div class="summary-container">

                <div class="summary-box">
                    <h3>Total Students</h3>

                    <p>
                        <?php echo $totalStudents; ?>
                    </p>
                </div>

                <div class="summary-box">
                    <h3>Total Courses</h3>

                    <p>
                        <?php echo $totalCourses; ?>
                    </p>
                </div>

                <div class="summary-box">
                    <h3>Average Enrolment</h3>

                    <p>
                        <?php
                        echo number_format($averageEnrolment, 2);
                        ?>
                    </p>
                </div>

            </div>

            <!-- Popular Course -->

            <div class="popular-course">

                <h2>Most Popular Course</h2>

                <?php if ($totalStudents > 0): ?>

                    <?php foreach ($popularCourses as $course): ?>

                        <p>
                            <strong>
                                <?php echo htmlspecialchars($course); ?>
                            </strong>
                            with
                            <strong>
                                <?php echo $highestEnrolment; ?>
                            </strong>
                            students.
                        </p>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>
                        No students are enrolled in any course.
                    </p>

                <?php endif; ?>

            </div>

            <!-- Course Table -->

            <h2 class="table-title">
                Course-wise Enrolment
            </h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Course</th>
                            <th>Students</th>
                            <th>Percentage</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($courses as $courseName => $studentCount): ?>

                            <tr>

                                <td>
                                    <?php
                                    echo htmlspecialchars($courseName);
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo $studentCount;
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo number_format(
                                        $coursePercentages[$courseName],
                                        2
                                    );
                                    ?>%
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- Analysis -->

            <div class="analysis">

                <h2>Enrolment Analysis</h2>

                <?php if ($totalStudents > 0): ?>

                    <p>
                        A total of
                        <strong><?php echo $totalStudents; ?></strong>
                        students are enrolled across
                        <strong><?php echo $totalCourses; ?></strong>
                        courses.
                    </p>

                    <p>
                        The average enrolment per course is
                        <strong>
                            <?php
                            echo number_format(
                                $averageEnrolment,
                                2
                            );
                            ?>
                        </strong>
                        students.
                    </p>

                    <p>
                        The highest enrolment is recorded for
                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $popularCourses[0]
                            );
                            ?>
                        </strong>
                        with
                        <strong>
                            <?php echo $highestEnrolment; ?>
                        </strong>
                        students.
                    </p>

                <?php else: ?>

                    <p>
                        Please enter at least one student enrolment
                        to generate a meaningful analysis.
                    </p>

                <?php endif; ?>

            </div>

            <a href="index.php" class="back-button">
                ← Enter New Data
            </a>

        </div>

    </div>

</body>

</html>