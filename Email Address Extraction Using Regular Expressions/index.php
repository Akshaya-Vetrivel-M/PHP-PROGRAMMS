<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Email Address Extraction</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Email Address Extraction</h1>

            <p class="description">
                Enter employee records containing email addresses
                to extract valid email IDs.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">

                    <label for="employee_records">
                        Employee Records
                    </label>

                    <textarea
                        id="employee_records"
                        name="employee_records"
                        rows="8"
                        placeholder="Example:&#10;John - john@gmail.com&#10;David - david@company.com&#10;Invalid - david@"
                        required
                    ></textarea>

                </div>

                <button type="submit">
                    Extract Email Addresses
                </button>

            </form>

        </div>

    </div>

</body>

</html>