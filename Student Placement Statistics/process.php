<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: index.php");
    exit();

}

/* Get student details */

$student1 = $_POST["student1"];
$package1 = $_POST["package1"];

$student2 = $_POST["student2"];
$package2 = $_POST["package2"];

$student3 = $_POST["student3"];
$package3 = $_POST["package3"];

$student4 = $_POST["student4"];
$package4 = $_POST["package4"];

/* Store data in multidimensional array */

$students = array(

    array(
        "name" => $student1,
        "package" => (float)$package1
    ),

    array(
        "name" => $student2,
        "package" => (float)$package2
    ),

    array(
        "name" => $student3,
        "package" => (float)$package3
    ),

    array(
        "name" => $student4,
        "package" => (float)$package4
    )

);

/* Sort students by package in descending order */

usort($students, function($a, $b) {

    if ($a["package"] == $b["package"]) {
        return 0;
    }

    return ($a["package"] < $b["package"]) ? 1 : -1;

});

/* Create package array */

$packages = array();

foreach ($students as $student) {

    $packages[] = $student["package"];

}

/* Calculate statistics */

$totalStudents = count($students);

$totalPackage = array_sum($packages);

$averagePackage = $totalPackage / $totalStudents;

$highestPackage = max($packages);

$lowestPackage = min($packages);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Placement Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="result-card">

<h1>Student Placement Report</h1>

<div class="success-message">

<h2>Report Generated Successfully</h2>

<p>
Placement statistics have been calculated successfully.
</p>

</div>

<div class="summary-container">

<div class="summary-box">

<h3>Total Students</h3>

<p>
<?php echo $totalStudents; ?>
</p>

</div>

<div class="summary-box">

<h3>Average Package</h3>

<p>
<?php echo number_format($averagePackage, 2); ?> LPA
</p>

</div>

<div class="summary-box">

<h3>Highest Package</h3>

<p>
<?php echo number_format($highestPackage, 2); ?> LPA
</p>

</div>

<div class="summary-box">

<h3>Lowest Package</h3>

<p>
<?php echo number_format($lowestPackage, 2); ?> LPA
</p>

</div>

</div>

<h2 class="section-title">
Department-wise / Student Ranking
</h2>

<div class="student-list">

<?php

$rank = 1;

foreach ($students as $student) {

?>

<div class="student-item">

<div class="rank">
<?php echo $rank; ?>
</div>

<div class="student-details">

<h3>
<?php echo htmlspecialchars($student["name"]); ?>
</h3>

<p>
Package:
<strong>
<?php echo number_format($student["package"], 2); ?> LPA
</strong>
</p>

</div>

</div>

<?php

$rank++;

}

?>

</div>

<div class="analysis">

<h2>Placement Analysis</h2>

<p>
A total of
<strong><?php echo $totalStudents; ?></strong>
students were included in the placement analysis.
</p>

<p>
The average placement package is
<strong>
<?php echo number_format($averagePackage, 2); ?> LPA
</strong>.
</p>

<p>
The highest package is
<strong>
<?php echo number_format($highestPackage, 2); ?> LPA
</strong>.
</p>

<p>
The lowest package is
<strong>
<?php echo number_format($lowestPackage, 2); ?> LPA
</strong>.
</p>

</div>

<a href="index.php" class="back-button">
&lt;- Enter New Data
</a>

</div>

</div>

</body>

</html>