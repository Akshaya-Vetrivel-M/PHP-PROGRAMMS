<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Get customer requests
$customerInputs = $_POST["customers"] ?? [];

// Create an empty queue
$queue = [];

// Add requests to the queue
foreach ($customerInputs as $customer) {

    $customer = trim($customer);

    if ($customer !== "") {
        array_push($queue, $customer);
    }
}

// Store original queue
$originalQueue = $queue;

// Process the queue using FIFO
$processedCustomers = [];

while (!empty($queue)) {

    // Remove the first customer
    $currentCustomer = array_shift($queue);

    $processedCustomers[] = $currentCustomer;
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

    <title>Support Queue Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Customer Support Queue</h1>

            <div class="success-message">

                <h2>Queue Processed Successfully</h2>

                <p>
                    Customer requests were processed
                    in First-In-First-Out order.
                </p>

            </div>

            <h2 class="section-title">
                Original Queue
            </h2>

            <div class="queue-list">

                <?php foreach ($originalQueue as $index => $customer): ?>

                    <div class="queue-item">

                        <span class="number">
                            <?php echo $index + 1; ?>
                        </span>

                        <span>
                            <?php echo htmlspecialchars($customer); ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

            <h2 class="section-title">
                Processing Order
            </h2>

            <div class="queue-list">

                <?php foreach ($processedCustomers as $index => $customer): ?>

                    <div class="queue-item">

                        <span class="number">
                            <?php echo $index + 1; ?>
                        </span>

                        <span>
                            <?php echo htmlspecialchars($customer); ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="info-message">

                <strong>FIFO Principle:</strong>

                The first customer added to the queue
                is the first customer to be processed.

            </div>

            <a href="index.php" class="back-button">
                ← Create New Queue
            </a>

        </div>

    </div>

</body>

</html>