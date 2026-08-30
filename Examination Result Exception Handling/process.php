<?php

$name = $_POST["name"];
$mark1 = $_POST["mark1"];
$mark2 = $_POST["mark2"];
$mark3 = $_POST["mark3"];

$total = $mark1 + $mark2 + $mark3;

$average = $total / 3;

if ($mark1 >= 35 && $mark2 >= 35 && $mark3 >= 35) {
    $result = "PASS";
} else {
    $result = "FAIL";
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Examination Result</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="result-card">

<h1>Examination Result</h1>

<div class="success-message">

<h2>Result Generated</h2>

<p>
Student result has been processed successfully.
</p>

</div>

<div class="student-box">

<h2>Student Details</h2>

<p>
Student Name:
<?php echo $name; ?>
</p>

</div>

<div class="marks-box">

<h2>Marks</h2>

<p>
Subject 1:
<?php echo $mark1; ?>
</p>

<p>
Subject 2:
<?php echo $mark2; ?>
</p>

<p>
Subject 3:
<?php echo $mark3; ?>
</p>

</div>

<div class="summary-box">

<h3>Total Marks</h3>

<p>
<?php echo $total; ?> / 300
</p>

</div>

<div class="summary-box">

<h3>Average Marks</h3>

<p>
<?php echo number_format($average, 2); ?>
</p>

</div>

<div class="result-box">

<h2>Result</h2>

<p>
<?php echo $result; ?>
</p>

</div>

<a href="index.php" class="back-button">
&lt;- Enter New Result
</a>

</div>

</div>

</body>

</html>