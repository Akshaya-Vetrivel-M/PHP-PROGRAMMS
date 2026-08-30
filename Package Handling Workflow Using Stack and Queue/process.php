<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$packageInput = trim($_POST["packages"] ?? "");

$packages = preg_split(
    "/\r\n|\r|\n/",
    $packageInput
);

// Create stack and queue
$stack = [];
$queue = [];

// Add packages
foreach ($packages as $package) {

    $package = trim($package);

    if ($package !== "") {

        // Stack operation
        array_push($stack, $package);

        // Queue operation
        array_push($queue, $package);
    }
}

// Process stack using LIFO
$stackOrder = [];

while (!empty($stack)) {

    $stackOrder[] = array_pop($stack);
}

// Process queue using FIFO
$queueOrder = [];

while (!empty($queue)) {

    $queueOrder[] = array_shift($queue);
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

    <title>Package Processing Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Package Processing Report</h1>

            <div class="success-message">

                <h2>Processing Completed</h2>

                <p>
                    Packages were processed using both
                    stack and queue operations.
                </p>

            </div>

            <div class="summary-box">

                <h3>Total Packages</h3>

                <p>
                    <?php echo count($packages); ?>
                </p>

            </div>

            <h2 class="section-title">
                Stack Processing - LIFO
            </h2>

            <p class="note">
                Last-In-First-Out: The last package added
                is processed first.
            </p>

            <div class="package-list">

                <?php foreach ($stackOrder as $index => $package): ?>

                    <div class="package-item">

                        <span class="number">
                            <?php echo $index + 1; ?>
                        </span>

                        <?php echo htmlspecialchars($package); ?>

                    </div>

                <?php endforeach; ?>

            </div>

            <h2 class="section-title">
                Queue Processing - FIFO
            </h2>

            <p class="note">
                First-In-First-Out: The first package added
                is processed first.
            </p>

            <div class="package-list">

                <?php foreach ($queueOrder as $index => $package): ?>

                    <div class="package-item">

                        <span class="number">
                            <?php echo $index + 1; ?>
                        </span>

                        <?php echo htmlspecialchars($package); ?>

                    </div>

                <?php endforeach; ?>

            </div>

            <a href="index.php" class="back-button">
                ← Process New Packages
            </a>

        </div>

    </div>

</body>

</html>