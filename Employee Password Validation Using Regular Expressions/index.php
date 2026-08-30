<?php
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST["password"] ?? "";

    if (empty($password)) {
        $message = "Please enter a password.";
        $messageType = "error";
    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
        $messageType = "error";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $message = "Password must contain at least one uppercase letter.";
        $messageType = "error";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $message = "Password must contain at least one lowercase letter.";
        $messageType = "error";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $message = "Password must contain at least one number.";
        $messageType = "error";
    } elseif (!preg_match("/[!@#$%^&*]/", $password)) {
        $message = "Password must contain at least one special character.";
        $messageType = "error";
    } else {
        $message = "Password is valid and meets all security requirements.";
        $messageType = "success";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Password Validation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Employee Password Validation</h1>
</header>

<main>
    <section class="validation-box">
        <h2>Password Validation</h2>
        <p class="description">
            Enter an employee password to check whether it satisfies the security requirements.
        </p>

        <form method="post" action="">
            <label for="password">Employee Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">Validate Password</button>
        </form>

        <?php if (!empty($message)): ?>
            <div class="message <?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="rules">
            <h3>Password Requirements</h3>
            <ul>
                <li>Minimum 8 characters</li>
                <li>At least one uppercase letter</li>
                <li>At least one lowercase letter</li>
                <li>At least one number</li>
                <li>At least one special character</li>
            </ul>
        </div>
    </section>
</main>

<footer>
    <p>CS23C10 – Web Design and Development</p>
</footer>

</body>
</html>