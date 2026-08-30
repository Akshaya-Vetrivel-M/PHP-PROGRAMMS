<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Browser History Using Stack</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Browser History</h1>

            <p class="description">
                Enter recently visited pages to manage browser
                history using stack operations.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">

                    <label for="pages">
                        Recently Visited Pages
                    </label>

                    <textarea
                        id="pages"
                        name="pages"
                        rows="7"
                        placeholder="Enter one page per line"
                        required
                    ></textarea>

                </div>

                <button type="submit">
                    View Browser History
                </button>

            </form>

        </div>

    </div>

</body>

</html>