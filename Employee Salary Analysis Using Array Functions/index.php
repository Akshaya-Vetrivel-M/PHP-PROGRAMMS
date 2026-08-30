<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Password Validation</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">

        <div class="card">

            <h1>Employee Password Validation</h1>

            <p class="description">
                Enter your employee password to check whether it satisfies
                the required security rules.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">
                    <label for="employee_name">Employee Name</label>
                    <input
                        type="text"
                        id="employee_name"
                        name="employee_name"
                        placeholder="Enter employee name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Employee Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        required
                    >
                </div>

                <div class="rules">
                    <h3>Password Requirements</h3>

                    <ul>
                        <li>Minimum 8 characters</li>
                        <li>At least one uppercase letter</li>
                        <li>At least one lowercase letter</li>
                        <li>At least one number</li>
                        <li>At least one special character</li>
                        <li>No spaces allowed</li>
                    </ul>
                </div>

                <button type="submit">
                    Validate Password
                </button>

            </form>

        </div>

    </div>

</body>
</html>