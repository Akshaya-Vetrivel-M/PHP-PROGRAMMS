<?php

$name = $_POST["name"];
$age = $_POST["age"];
$phone = $_POST["phone"];
$disease = $_POST["disease"];

$error = "";

if ($name == "") {

    $error = "Patient name is required.";

}

if ($age == "") {

    $error = "Patient age is required.";

}

if ($age != "" && !is_numeric($age)) {

    $error = "Patient age must be a number.";

}

if ($phone == "") {

    $error = "Phone number is required.";

}

if ($phone != "" && strlen($phone) != 10) {

    $error = "Phone number must contain 10 digits.";

}

if ($disease == "") {

    $error = "Disease is required.";

}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Patient Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card">

<h1>Patient Processing Report</h1>

<?php

if ($error != "") {

    echo "<h2>Validation Error</h2>";

    echo "<p>" . $error . "</p>";

} else {

    echo "<h2>Patient Data Processed Successfully</h2>";

    echo "<p>Patient Name: " . $name . "</p>";

    echo "<p>Age: " . $age . "</p>";

    echo "<p>Phone Number: " . $phone . "</p>";

    echo "<p>Disease: " . $disease . "</p>";

    echo "<h3>Validation Status</h3>";

    echo "<p>All patient details are valid.</p>";

}

?>

<br>

<a href="index.php">
Enter New Patient
</a>

</div>

</div>

</body>

</html>