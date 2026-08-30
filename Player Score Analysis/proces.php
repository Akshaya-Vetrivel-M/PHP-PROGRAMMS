<?php

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");

    exit();
}

// Get player names and scores
$players = $_POST["players"] ?? [];

$scores = $_POST["scores"] ?? [];

// Convert scores into integers
$scores = array_map("intval", $scores);

// Count players
$totalPlayers = count($scores);

// Calculate total score
$totalScore = array_sum($scores);

// Find highest score
$highestScore = max($scores);

// Find lowest score
$lowestScore = min($scores);

// Calculate average score
$averageScore = $totalScore / $totalPlayers;

// Find player with highest score
$highestIndex = array_search(
    $highestScore,
    $scores
);

$highestPlayer = $players[$highestIndex];

// Find player with lowest score
$lowestIndex = array_search(
    $lowestScore,
    $scores
);

$lowestPlayer = $players[$lowestIndex];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Player Score Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <h1>Player Score Analysis</h1>

            <!-- Summary -->

            <div class="summary-container">

                <div class="summary-box">

                    <h3>Highest Score</h3>

                    <p>
                        <?php echo $highestScore; ?>
                    </p>

                </div>

                <div class="summary-box">

                    <h3>Lowest Score</h3>

                    <p>
                        <?php echo $lowestScore; ?>
                    </p>

                </div>

                <div class="summary-box">

                    <h3>Average Score</h3>

                    <p>
                        <?php
                        echo number_format(
                            $averageScore,
                            2
                        );
                        ?>
                    </p>

                </div>

            </div>

            <!-- Highest Score -->

            <div class="highlight-box">

                <h2>Top Player</h2>

                <p>

                    <strong>
                        <?php
                        echo htmlspecialchars($highestPlayer);
                        ?>
                    </strong>

                    achieved the highest score of

                    <strong>
                        <?php echo $highestScore; ?>
                    </strong>.

                </p>

            </div>

            <!-- Lowest Score -->

            <div class="low-box">

                <h2>Lowest Score</h2>

                <p>

                    <strong>
                        <?php
                        echo htmlspecialchars($lowestPlayer);
                        ?>
                    </strong>

                    achieved the lowest score of

                    <strong>
                        <?php echo $lowestScore; ?>
                    </strong>.

                </p>

            </div>

            <!-- Player Table -->

            <h2 class="section-title">
                Player-wise Scores
            </h2>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>
                                Player
                            </th>

                            <th>
                                Score
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        foreach ($players as $index => $player):
                        ?>

                            <tr>

                                <td>
                                    <?php
                                    echo htmlspecialchars($player);
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo $scores[$index];
                                    ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- Additional Information -->

            <div class="info-message">

                <p>
                    <strong>Total Players:</strong>
                    <?php echo $totalPlayers; ?>
                </p>

                <p>
                    <strong>Total Score:</strong>
                    <?php echo $totalScore; ?>
                </p>

                <p>
                    <strong>Average Score:</strong>
                    <?php
                    echo number_format(
                        $averageScore,
                        2
                    );
                    ?>
                </p>

            </div>

            <a href="index.php" class="back-button">
                ← Enter New Scores
            </a>

        </div>

    </div>

</body>

</html>