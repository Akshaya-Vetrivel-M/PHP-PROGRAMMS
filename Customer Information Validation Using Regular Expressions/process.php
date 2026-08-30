<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$name = trim($_POST["name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$account = trim($_POST["account"] ?? "");

// Regular expressions
$namePattern = "/^[A-Za-z ]{2,50}$/";
$phonePattern = "/^[0-9]{10}$/";
$emailPattern = "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";
$accountPattern = "/^[0-9]{10}$/";

// Validation
$nameValid = preg_match($namePattern, $name);
$phoneValid = preg_match($phonePattern, $phone);
$emailValid = preg_match($emailPattern, $email);
$accountValid = preg_match($accountPattern, $account);

$allValid = $nameValid && $phoneValid && $emailValid && $accountValid;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Validation Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Customer Validation Report</h1>

            <?php if ($allValid): ?>

                <div class="success-message">

                    <h2>Validation Successful</h2>

                    <p>
                        All customer information has been
                        validated successfully.
                    </p>

                </div>

            <?php else: ?>

                <div class="error-message">

                    <h2>Validation Failed</h2>

                    <p>
                        Please check the fields marked as invalid.
                    </p>

                </div>

            <?php endif; ?>

            <div class="validation-list">

                <div class="validation-item">

                    <strong>Customer Name:</strong>

                    <?php if ($nameValid): ?>

                        <span class="valid">Valid</span>

                    <?php else: ?>

                        <span class="invalid">Invalid</span>

                    <?php endif; ?>

                </div>

                <div class="validation-item">

                    <strong>Phone Number:</strong>

                    <?php if ($phoneValid): ?>

                        <span class="valid">Valid</span>

                    <?php else: ?>

                        <span class="invalid">Invalid</span>

                    <?php endif; ?>

                </div>

                <div class="validation-item">

                    <strong>Email ID:</strong>

                    <?php if ($emailValid): ?>

                        <span class="valid">Valid</span>

                    <?php else: ?>

                        <span class="invalid">Invalid</span>

                    <?php endif; ?>

                </div>

                <div class="validation-item">

                    <strong>Account Number:</strong>

                    <?php if ($accountValid): ?>

                        <span class="valid">Valid</span>

                    <?php else: ?>

                        <span class="invalid">Invalid</span>

                    <?php endif; ?>

                </div>

            </div>

            <a href="index.php" class="back-button">
                ← Enter New Customer
            </a>

        </div>

    </div>

</body>

</html>