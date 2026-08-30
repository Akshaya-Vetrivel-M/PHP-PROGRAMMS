<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

// Regular expression patterns
$namePattern = "/^[A-Za-z ]{2,50}$/";
$emailPattern = "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";
$phonePattern = "/^[0-9]{10}$/";
$usernamePattern = "/^[A-Za-z0-9_]{5,20}$/";
$passwordPattern = "/^(?=.*[A-Za-z])(?=.*[0-9]).{8,}$/";

// Validate fields
$nameValid = preg_match($namePattern, $name);
$emailValid = preg_match($emailPattern, $email);
$phoneValid = preg_match($phonePattern, $phone);
$usernameValid = preg_match($usernamePattern, $username);
$passwordValid = preg_match($passwordPattern, $password);

$allValid =
    $nameValid &&
    $emailValid &&
    $phoneValid &&
    $usernameValid &&
    $passwordValid;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Registration Validation Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Registration Validation Report</h1>

            <?php if ($allValid): ?>

                <div class="success-message">

                    <h2>Registration Details Valid</h2>

                    <p>
                        All entered registration details
                        passed the validation checks.
                    </p>

                </div>

            <?php else: ?>

                <div class="error-message">

                    <h2>Invalid Registration Details</h2>

                    <p>
                        One or more entries failed validation.
                        Please correct the invalid fields.
                    </p>

                </div>

            <?php endif; ?>

            <div class="validation-list">

                <div class="validation-item">
                    <strong>Full Name</strong>

                    <?php if ($nameValid): ?>
                        <span class="valid">Valid</span>
                    <?php else: ?>
                        <span class="invalid">Invalid</span>
                    <?php endif; ?>
                </div>

                <div class="validation-item">
                    <strong>Email Address</strong>

                    <?php if ($emailValid): ?>
                        <span class="valid">Valid</span>
                    <?php else: ?>
                        <span class="invalid">Invalid</span>
                    <?php endif; ?>
                </div>

                <div class="validation-item">
                    <strong>Phone Number</strong>

                    <?php if ($phoneValid): ?>
                        <span class="valid">Valid</span>
                    <?php else: ?>
                        <span class="invalid">Invalid</span>
                    <?php endif; ?>
                </div>

                <div class="validation-item">
                    <strong>Username</strong>

                    <?php if ($usernameValid): ?>
                        <span class="valid">Valid</span>
                    <?php else: ?>
                        <span class="invalid">Invalid</span>
                    <?php endif; ?>
                </div>

                <div class="validation-item">
                    <strong>Password</strong>

                    <?php if ($passwordValid): ?>
                        <span class="valid">Valid</span>
                    <?php else: ?>
                        <span class="invalid">Invalid</span>
                    <?php endif; ?>
                </div>

            </div>

            <a href="index.php" class="back-button">
                ← Register Another Customer
            </a>

        </div>

    </div>

</body>

</html>