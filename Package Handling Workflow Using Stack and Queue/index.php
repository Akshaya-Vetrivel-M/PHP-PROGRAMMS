<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Package Handling Workflow</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Package Handling Workflow</h1>

            <p class="description">
                Enter package names to demonstrate stack and
                queue operations.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">

                    <label for="packages">
                        Package Details
                    </label>

                    <textarea
                        id="packages"
                        name="packages"
                        rows="7"
                        placeholder="Enter one package per line"
                        required
                    ></textarea>

                </div>

                <button type="submit">
                    Process Packages
                </button>

            </form>

        </div>

    </div>

</body>

</html>