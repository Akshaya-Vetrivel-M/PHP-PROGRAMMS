<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$errorMessage = "";

$employee = "";
$salary = 0;
$days = 0;
$absent = 0;
$dailySalary = 0;
$payableDays = 0;
$finalSalary = 0;

try {

    $employee = $_POST["employee"];
    $salary = $_POST["salary"];
    $days = $_POST["days"];
    $absent = $_POST["absent"];

    if ($employee == "") {
        throw new Exception("Employee name cannot be empty.");
    }

    if (!is_numeric($salary)) {
        throw new Exception("Please enter a valid salary.");
    }

    if (!is_numeric($days)) {
        throw new Exception("Please enter valid working days.");
    }

    if (!is_numeric($absent)) {
        throw new Exception("Please enter valid absent days.");
    }

    $salary = (float) $salary;
    $days = (int) $days;
    $absent = (int) $absent;

    if ($salary < 0) {
        throw new Exception("Salary cannot be negative.");
    }

    if ($days <= 0) {
        throw new Exception("Working days must be greater than zero.");
    }

    if ($absent < 0) {
        throw new Exception("Absent days cannot be negative.");
    }

    if ($absent > $days) {
        throw new Exception("Absent days cannot be greater than working days.");
    }

    $dailySalary = $salary / $days;

    $payableDays = $days - $absent;

    $finalSalary = $dailySalary * $payableDays;

}
catch (Exception $e) {

    $errorMessage = $e->getMessage();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payroll Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="result-card">

        <h1>Payroll Report</h1>

        <?php if ($errorMessage != "") { ?>

            <div class="error-message">

                <h2>Payroll Error</h2>

                <p>
                    <?php echo $errorMessage; ?>
                </p>

            </div>

        <?php } else { ?>

            <div class="success-message">

                <h2>Payroll Calculated Successfully</h2>

                <p>
                    Employee payroll has been processed successfully.
                </p>

            </div>

            <div class="summary-box">

                <h3>Employee Name</h3>

                <p>
                    <?php echo $employee; ?>
                </p>

            </div>

            <div class="summary-box">

                <h3>Monthly Salary</h3>

                <p>
                    Rs. <?php echo $salary; ?>
                </p>

            </div>

            <div class="summary-box">

                <h3>Working Days</h3>

                <p>
                    <?php echo $days; ?>
                </p>

            </div>

            <div class="summary-box">

                <h3>Absent Days</h3>

                <p>
                    <?php echo $absent; ?>
                </p>

            </div>

            <div class="summary-box">

                <h3>Payable Days</h3>

                <p>
                    <?php echo $payableDays; ?>
                </p>

            </div>

            <div class="summary-box">

                <h3>Daily Salary</h3>

                <p>
                    Rs. <?php echo $dailySalary; ?>
                </p>

            </div>

            <div class="summary-box final-box">

                <h3>Final Salary</h3>

                <p>
                    Rs. <?php echo $finalSalary; ?>
                </p>

            </div>

        <?php } ?>

        <a href="index.php" class="back-button">
            &lt;- Calculate Another Payroll
        </a>

    </div>

</div>

</body>

</html>