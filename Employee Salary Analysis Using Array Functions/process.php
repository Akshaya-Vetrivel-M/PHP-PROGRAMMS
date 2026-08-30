<?php

$employeeName = "";
$password = "";
$errors = [];
$isValid = true;

// Check whether the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get employee name
    $employeeName = trim($_POST["employee_name"] ?? "");

    // Get password
    $password = $_POST["password"] ?? "";

    // Validate employee name
    if ($employeeName === "") {
        $errors[] = "Employee name is required.";
        $isValid = false;
    }

    // Validate password
    if ($password === "") {
        $errors[] = "Password is required.";
        $isValid = false;
    } else {

        // Rule 1: Minimum 8 characters
        if (strlen($password) < 8) {
            $errors[] = "Password must contain at least 8 characters.";
            $isValid = false;
        }

        // Rule 2: At least one uppercase letter
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "Password must contain at least one uppercase letter.";
            $isValid = false;
        }

        // Rule 3: At least one lowercase letter
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = "Password must contain at least one lowercase letter.";
            $isValid = false;
        }

        // Rule 4: At least one number
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must contain at least one number.";
            $isValid = false;
        }

        // Rule 5: At least one special character
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = "Password must contain at least one special character.";
            $isValid = false;
        }

        // Rule 6: No spaces allowed
        if (preg_match('/\s/', $password)) {
            $errors[] = "Password must not contain spaces.";
            $isValid = false;
        }
    }

} else {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Password Validation Result</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Password Validation Result</h1>

            <div class="employee-info">
                <p>
                    <strong>Employee Name:</strong>
                    <?php echo htmlspecialchars($employeeName); ?>
                </p>
            </div>

            <?php if ($isValid): ?>

                <div class="success-message">
                    <h2>✓ Password Valid</h2>

                    <p>
                        The password entered by
                        <strong>
                            <?php echo htmlspecialchars($employeeName); ?>
                        </strong>
                        satisfies all the security requirements.
                    </p>
                </div>

                <div class="valid-rules">
                    <h3>Validation Status</h3>

                    <ul>
                        <li>✓ Minimum 8 characters</li>
                        <li>✓ Contains uppercase letter</li>
                        <li>✓ Contains lowercase letter</li>
                        <li>✓ Contains a number</li>
                        <li>✓ Contains a special character</li>
                        <li>✓ Does not contain spaces</li>
                    </ul>
                </div>

            <?php else: ?>

                <div class="error-message">
                    <h2>✗ Password Invalid</h2>

                    <p>
                        The password does not satisfy the required
                        security rules.
                    </p>
                </div>

                <div class="error-list">

                    <h3>Please correct the following:</h3>

                    <ul>

                        <?php foreach ($errors as $error): ?>

                            <li>
                                <?php echo htmlspecialchars($error); ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>

            <a href="index.php" class="back-button">
                ← Try Another Password
            </a>

        </div>

    </div>

</body>
</html>