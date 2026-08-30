<?php

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");

    exit();
}

// Get page information
$pageInput = trim($_POST["pages"] ?? "");

// Convert input into an array
$pages = preg_split(
    "/\r\n|\r|\n/",
    $pageInput
);

// Create browser history stack
$history = [];

// Push each page into the stack
foreach ($pages as $page) {

    $page = trim($page);

    if ($page !== "") {

        array_push($history, $page);
    }
}

// Store total number of pages
$totalPages = count($history);

// Create array for processed history
$recentHistory = [];

// Pop pages from stack
while (!empty($history)) {

    $recentHistory[] = array_pop($history);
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

    <title>Browser History Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Browser History Report</h1>

            <!-- Success Message -->

            <div class="success-message">

                <h2>History Processed Successfully</h2>

                <p>
                    The browser history has been processed
                    using stack operations.
                </p>

            </div>

            <!-- Summary -->

            <div class="summary-box">

                <h3>Total Pages Visited</h3>

                <p>
                    <?php echo $totalPages; ?>
                </p>

            </div>

            <!-- History -->

            <h2 class="section-title">
                Recently Visited Pages
            </h2>

            <div class="history-list">

                <?php foreach ($recentHistory as $index => $page): ?>

                    <div class="history-item">

                        <span class="number">
                            <?php echo $index + 1; ?>
                        </span>

                        <span>
                            <?php
                            echo htmlspecialchars($page);
                            ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Explanation -->

            <div class="info-message">

                <h3>Stack Operation</h3>

                <p>
                    Browser history follows the
                    <strong>Last-In-First-Out (LIFO)</strong>
                    principle. Therefore, the most recently
                    visited page is displayed first.
                </p>

            </div>

            <a href="index.php" class="back-button">
                ← Enter New History
            </a>

        </div>

    </div>

</body>

</html>