<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Get loan details
$loanAmount = (float) ($_POST["amount"] ?? 0);
$annualRate = (float) ($_POST["rate"] ?? 0);
$years = (int) ($_POST["years"] ?? 0);

// Convert years into months
$totalMonths = $years * 12;

// Convert annual interest rate to monthly rate
$monthlyRate = $annualRate / 12 / 100;

// Calculate EMI
if ($monthlyRate > 0) {

    $emi = $loanAmount *
        $monthlyRate *
        pow(1 + $monthlyRate, $totalMonths)
        /
        (pow(1 + $monthlyRate, $totalMonths) - 1);

} else {

    $emi = $loanAmount / $totalMonths;
}

// Total payment
$totalPayment = $emi * $totalMonths;

// Total interest
$totalInterest = $totalPayment - $loanAmount;

// Generate repayment schedule
$balance = $loanAmount;

$schedule = [];

for ($month = 1; $month <= $totalMonths; $month++) {

    $interest = $balance * $monthlyRate;

    $principal = $emi - $interest;

    // Prevent negative remaining balance
    if ($principal > $balance) {
        $principal = $balance;
    }

    $balance -= $principal;

    if ($balance < 0) {
        $balance = 0;
    }

    $schedule[] = [
        "month" => $month,
        "emi" => $emi,
        "principal" => $principal,
        "interest" => $interest,
        "balance" => $balance
    ];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Loan Repayment Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Loan Repayment Report</h1>

            <div class="summary-container">

                <div class="summary-box">

                    <h3>Loan Amount</h3>

                    <p>
                        ₹<?php echo number_format($loanAmount, 2); ?>
                    </p>

                </div>

                <div class="summary-box">

                    <h3>Monthly EMI</h3>

                    <p>
                        ₹<?php echo number_format($emi, 2); ?>
                    </p>

                </div>

                <div class="summary-box">

                    <h3>Total Interest</h3>

                    <p>
                        ₹<?php echo number_format($totalInterest, 2); ?>
                    </p>

                </div>

            </div>

            <div class="info-message">

                <p>
                    <strong>Annual Interest Rate:</strong>
                    <?php echo $annualRate; ?>%
                </p>

                <p>
                    <strong>Loan Period:</strong>
                    <?php echo $years; ?> years
                </p>

                <p>
                    <strong>Total Payment:</strong>
                    ₹<?php echo number_format($totalPayment, 2); ?>
                </p>

            </div>

            <h2 class="section-title">
                Repayment Schedule
            </h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>
                            <th>Month</th>
                            <th>EMI</th>
                            <th>Principal</th>
                            <th>Interest</th>
                            <th>Balance</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($schedule as $payment): ?>

                            <tr>

                                <td>
                                    <?php echo $payment["month"]; ?>
                                </td>

                                <td>
                                    ₹<?php
                                    echo number_format(
                                        $payment["emi"],
                                        2
                                    );
                                    ?>
                                </td>

                                <td>
                                    ₹<?php
                                    echo number_format(
                                        $payment["principal"],
                                        2
                                    );
                                    ?>
                                </td>

                                <td>
                                    ₹<?php
                                    echo number_format(
                                        $payment["interest"],
                                        2
                                    );
                                    ?>
                                </td>

                                <td>
                                    ₹<?php
                                    echo number_format(
                                        $payment["balance"],
                                        2
                                    );
                                    ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <a href="index.php" class="back-button">
                ← Calculate Another Loan
            </a>

        </div>

    </div>

</body>

</html>
```