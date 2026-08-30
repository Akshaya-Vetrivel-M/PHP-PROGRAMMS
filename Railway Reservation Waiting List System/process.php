<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Get input values
$confirmedSeats = (int) ($_POST["confirmed"] ?? 0);
$waitingInput = trim($_POST["waiting"] ?? "");
$cancellations = (int) ($_POST["cancelled"] ?? 0);

// Create waiting list queue
$waitingList = [];

$passengers = preg_split(
    "/\r\n|\r|\n/",
    $waitingInput
);

foreach ($passengers as $passenger) {

    $passenger = trim($passenger);

    if ($passenger !== "") {
        array_push($waitingList, $passenger);
    }
}

// Store original waiting list
$originalWaitingList = $waitingList;

// Process cancellations
$confirmedSeats += $cancellations;

// Allocate seats using FIFO
$allocatedPassengers = [];

for ($i = 0; $i < $cancellations; $i++) {

    if (!empty($waitingList)) {

        $passenger = array_shift($waitingList);

        $allocatedPassengers[] = $passenger;
    }
}

$remainingWaiting = count($waitingList);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Railway Reservation Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Railway Reservation Report</h1>

            <div class="summary-container">

                <div class="summary-box">

                    <h3>Waiting Passengers</h3>

                    <p>
                        <?php echo count($originalWaitingList); ?>
                    </p>

                </div>

                <div class="summary-box">

                    <h3>Cancellations</h3>

                    <p>
                        <?php echo $cancellations; ?>
                    </p>

                </div>

                <div class="summary-box">

                    <h3>Seats Allocated</h3>

                    <p>
                        <?php echo count($allocatedPassengers); ?>
                    </p>

                </div>

            </div>

            <div class="success-message">

                <h2>Reservation Status</h2>

                <?php if (!empty($allocatedPassengers)): ?>

                    <p>
                        Confirmed seats have been allocated to
                        waiting-list passengers according to FIFO order.
                    </p>

                <?php else: ?>

                    <p>
                        No waiting-list passenger could be allocated
                        a confirmed seat.
                    </p>

                <?php endif; ?>

            </div>

            <h2 class="section-title">
                Confirmed Passengers
            </h2>

            <div class="passenger-list">

                <?php if (!empty($allocatedPassengers)): ?>

                    <?php foreach ($allocatedPassengers as $index => $passenger): ?>

                        <div class="passenger-item">

                            <span class="number">
                                <?php echo $index + 1; ?>
                            </span>

                            <?php echo htmlspecialchars($passenger); ?>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>No passengers were confirmed.</p>

                <?php endif; ?>

            </div>

            <h2 class="section-title">
                Remaining Waiting List
            </h2>

            <div class="passenger-list">

                <?php if (!empty($waitingList)): ?>

                    <?php foreach ($waitingList as $index => $passenger): ?>

                        <div class="passenger-item">

                            <span class="number">
                                <?php echo $index + 1; ?>
                            </span>

                            <?php echo htmlspecialchars($passenger); ?>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>No passengers are currently waiting.</p>

                <?php endif; ?>

            </div>

            <a href="index.php" class="back-button">
                ← Enter New Reservation
            </a>

        </div>

    </div>

</body>

</html>