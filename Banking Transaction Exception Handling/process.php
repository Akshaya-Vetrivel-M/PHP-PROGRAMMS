<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$balance = $_POST["balance"] ?? "";
$transactions = $_POST["transactions"] ?? "";

$errorMessage = "";
$averageTransaction = 0;

try {

    if ($balance == "" || !is_numeric($balance)) {
        throw new Exception("Please enter a valid account balance.");
    }

    if ($transactions == "" || !is_numeric($transactions)) {
        throw new Exception("Please enter a valid number of transactions.");
    }

    $balance = (float)$balance;
    $transactions = (int)$transactions;

    if ($balance < 0) {
        throw new Exception("Account balance cannot be negative.");
    }

    if ($transactions <= 0) {
        throw new Exception("Number of transactions must be greater than zero.");
    }

    $averageTransaction = $balance / $transactions;

}
catch (Exception $e) {

    $errorMessage = $e->getMessage();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Banking Transaction Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="result-card">

        <h1>Banking Transaction Report</h1>

        <?php

        if ($errorMessage != "") {

        ?>

            <div class="error-message">

                <h2>Transaction Error</h2>

                <p>
                    <?php echo $errorMessage; ?>
                </p>

            </div>

        <?php

        } else {

        ?>

            <div class="success-message">

                <h2>Transaction Successful</h2>

                <p>
                    Transaction processed successfully.
                </p>

            </div>

            <div class="summary-box">

                <h3>Account Balance</h3>

                <p>
                    ₹<?php echo $balance; ?>
                </p>

            </div>

            <div class="summary-box">

                <h3>Number of Transactions</h3>

                <p>
                    <?php echo $transactions; ?>
                </p>

            </div>

            <div class="summary-box">

                <h3>Average Transaction</h3>

                <p>
                    ₹<?php echo $averageTransaction; ?>
                </p>

            </div>

        <?php

        }

        ?>

        <a href="index.php" class="back-button">
            ← Try Another Transaction
        </a>

    </div>

</div>

</body>

</html>