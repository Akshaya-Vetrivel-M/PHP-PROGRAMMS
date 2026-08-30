<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Loan Repayment Calculator</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Loan Repayment Calculator</h1>

            <p class="description">
                Enter loan details to calculate EMI and
                generate a repayment schedule.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">

                    <label for="amount">
                        Loan Amount (₹)
                    </label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        min="1"
                        step="0.01"
                        placeholder="Enter loan amount"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="rate">
                        Annual Interest Rate (%)
                    </label>

                    <input
                        type="number"
                        id="rate"
                        name="rate"
                        min="0"
                        step="0.01"
                        placeholder="Enter annual interest rate"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="years">
                        Loan Period (Years)
                    </label>

                    <input
                        type="number"
                        id="years"
                        name="years"
                        min="1"
                        max="30"
                        placeholder="Enter loan period"
                        required
                    >

                </div>

                <button type="submit">
                    Calculate Repayment
                </button>

            </form>

        </div>

    </div>

</body>

</html>
```