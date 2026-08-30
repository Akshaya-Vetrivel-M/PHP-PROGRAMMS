<?php

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Get employee records
$employeeRecords = trim($_POST["employee_records"] ?? "");

// Regular expression for email addresses
$emailPattern = '/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/';

// Extract valid email addresses
preg_match_all($emailPattern, $employeeRecords, $matches);

$emails = $matches[0] ?? [];

// Remove duplicate email addresses
$emails = array_unique($emails);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Email Extraction Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Email Extraction Report</h1>

            <?php if (count($emails) > 0): ?>

                <div class="success-message">

                    <h2>Valid Email Addresses Found</h2>

                    <p>
                        A total of
                        <strong><?php echo count($emails); ?></strong>
                        valid email address(es) were identified.
                    </p>

                </div>

                <div class="email-list">

                    <?php foreach ($emails as $email): ?>

                        <div class="email-box">
                            <?php echo htmlspecialchars($email); ?>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="info-message">

                    <h2>No Valid Email Addresses</h2>

                    <p>
                        No valid email addresses were found in the
                        entered employee records.
                    </p>

                </div>

            <?php endif; ?>

            <a href="index.php" class="back-button">
                ← Enter New Records
            </a>

        </div>

    </div>

</body>

</html>