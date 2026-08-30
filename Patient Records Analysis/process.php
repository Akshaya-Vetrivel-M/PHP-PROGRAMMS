<?php

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Get input values
$cardiologyCount = (int) ($_POST["cardiology_count"] ?? 0);
$cardiologyAge = (int) ($_POST["cardiology_age"] ?? 0);

$neurologyCount = (int) ($_POST["neurology_count"] ?? 0);
$neurologyAge = (int) ($_POST["neurology_age"] ?? 0);

$orthopedicCount = (int) ($_POST["orthopedic_count"] ?? 0);
$orthopedicAge = (int) ($_POST["orthopedic_age"] ?? 0);

$generalCount = (int) ($_POST["general_count"] ?? 0);
$generalAge = (int) ($_POST["general_age"] ?? 0);


// Store patient data using a multidimensional array
$patients = [

    "Cardiology" => [
        "count" => $cardiologyCount,
        "total_age" => $cardiologyAge
    ],

    "Neurology" => [
        "count" => $neurologyCount,
        "total_age" => $neurologyAge
    ],

    "Orthopedics" => [
        "count" => $orthopedicCount,
        "total_age" => $orthopedicAge
    ],

    "General Medicine" => [
        "count" => $generalCount,
        "total_age" => $generalAge
    ]
];


// Calculate total patients
$totalPatients = 0;

foreach ($patients as $department) {
    $totalPatients += $department["count"];
}


// Calculate total age
$totalAge = 0;

foreach ($patients as $department) {
    $totalAge += $department["total_age"];
}


// Calculate average age
if ($totalPatients > 0) {
    $averageAge = $totalAge / $totalPatients;
} else {
    $averageAge = 0;
}


// Find department with highest patient count
$departmentCounts = [];

foreach ($patients as $departmentName => $departmentData) {
    $departmentCounts[$departmentName] = $departmentData["count"];
}

$highestCount = max($departmentCounts);

$largestDepartments = array_keys(
    $departmentCounts,
    $highestCount,
    true
);


// Calculate department-wise average age
$departmentAverageAge = [];

foreach ($patients as $departmentName => $departmentData) {

    if ($departmentData["count"] > 0) {

        $departmentAverageAge[$departmentName] =
            $departmentData["total_age"] /
            $departmentData["count"];

    } else {

        $departmentAverageAge[$departmentName] = 0;

    }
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

    <title>Patient Analysis Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Patient Analysis Report</h1>


            <!-- Summary -->

            <div class="summary-container">

                <div class="summary-box">

                    <h3>Total Patients</h3>

                    <p>
                        <?php echo $totalPatients; ?>
                    </p>

                </div>


                <div class="summary-box">

                    <h3>Departments</h3>

                    <p>
                        <?php echo count($patients); ?>
                    </p>

                </div>


                <div class="summary-box">

                    <h3>Average Age</h3>

                    <p>
                        <?php
                        echo number_format($averageAge, 2);
                        ?>
                    </p>

                </div>

            </div>


            <!-- Largest Department -->

            <div class="highlight">

                <h2>Department with Highest Patients</h2>

                <?php if ($totalPatients > 0): ?>

                    <?php foreach ($largestDepartments as $department): ?>

                        <p>
                            <strong>
                                <?php
                                echo htmlspecialchars($department);
                                ?>
                            </strong>

                            has

                            <strong>
                                <?php echo $highestCount; ?>
                            </strong>

                            patients.
                        </p>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>
                        No patient records are available.
                    </p>

                <?php endif; ?>

            </div>


            <!-- Department Report -->

            <h2 class="section-title">
                Department-wise Patient Report
            </h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>Department</th>

                            <th>Patients</th>

                            <th>Total Age</th>

                            <th>Average Age</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        foreach (
                            $patients
                            as $departmentName => $departmentData
                        ):
                        ?>

                            <tr>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $departmentName
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo $departmentData["count"];
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo $departmentData["total_age"];
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo number_format(
                                        $departmentAverageAge[
                                            $departmentName
                                        ],
                                        2
                                    );
                                    ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


            <!-- Treatment Statistics -->

            <div class="statistics">

                <h2>Treatment Statistics</h2>

                <p>
                    Total number of patients treated:
                    <strong>
                        <?php echo $totalPatients; ?>
                    </strong>
                </p>

                <p>
                    Overall average patient age:
                    <strong>
                        <?php
                        echo number_format(
                            $averageAge,
                            2
                        );
                        ?>
                    </strong>
                </p>

                <p>
                    Department with maximum patients:
                    <strong>
                        <?php
                        echo htmlspecialchars(
                            $largestDepartments[0]
                        );
                        ?>
                    </strong>
                </p>

                <p>
                    Maximum patients in a department:
                    <strong>
                        <?php echo $highestCount; ?>
                    </strong>
                </p>

            </div>


            <a href="index.php" class="back-button">
                ← Enter New Data
            </a>

        </div>

    </div>

</body>

</html>