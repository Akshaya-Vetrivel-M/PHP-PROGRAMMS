<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Sales Trend Analysis</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Sales Trend Analysis</h1>

            <p class="description">
                Enter historical sales values to calculate
                growth percentages and identify sales trends.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">

                    <label for="sales1">
                        January Sales
                    </label>

                    <input
                        type="number"
                        id="sales1"
                        name="sales[]"
                        min="0"
                        step="0.01"
                        placeholder="Enter January sales"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="sales2">
                        February Sales
                    </label>

                    <input
                        type="number"
                        id="sales2"
                        name="sales[]"
                        min="0"
                        step="0.01"
                        placeholder="Enter February sales"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="sales3">
                        March Sales
                    </label>

                    <input
                        type="number"
                        id="sales3"
                        name="sales[]"
                        min="0"
                        step="0.01"
                        placeholder="Enter March sales"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="sales4">
                        April Sales
                    </label>

                    <input
                        type="number"
                        id="sales4"
                        name="sales[]"
                        min="0"
                        step="0.01"
                        placeholder="Enter April sales"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="sales5">
                        May Sales
                    </label>

                    <input
                        type="number"
                        id="sales5"
                        name="sales[]"
                        min="0"
                        step="0.01"
                        placeholder="Enter May sales"
                        required
                    >

                </div>

                <button type="submit">
                    Analyze Sales
                </button>

            </form>

        </div>

    </div>

</body>

</html>