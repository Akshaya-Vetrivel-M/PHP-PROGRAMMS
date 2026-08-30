<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit();

}

$prices = $_POST["prices"] ?? [];

$prices = array_map("floatval", $prices);

$days = [
    "Day 1",
    "Day 2",
    "Day 3",
    "Day 4",
    "Day 5"
];

$highestPrice = max($prices);

$lowestPrice = min($prices);

$totalPrice = array_sum($prices);

$averagePrice =
    $totalPrice / count($prices);

$highestIndex =
    array_search($highestPrice, $prices);

$lowestIndex =
    array_search($lowestPrice, $prices);

$firstPrice = $prices[0];

$lastPrice = $prices[count($prices) - 1];

if ($firstPrice > 0) {

    $performance =
        (($lastPrice - $firstPrice)
        / $firstPrice) * 100;

} else {

    $performance = 0;

}

if ($performance > 0) {

    $status = "Stock Price Increased";

} elseif ($performance < 0) {

    $status = "Stock Price Decreased";

} else {

    $status = "Stock Price Remained Stable";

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

<title>Stock Performance Report</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="result-card">

<h1>Stock Performance Report</h1>

<div class="summary-container">

<div class="summary-box">

<h3>Highest Price</h3>

<p>
₹<?php echo number_format($highestPrice, 2); ?>
</p>

</div>

<div class="summary-box">

<h3>Lowest Price</h3>

<p>
₹<?php echo number_format($lowestPrice, 2); ?>
</p>

</div>

<div class="summary-box">

<h3>Average Price</h3>

<p>
₹<?php echo number_format($averagePrice, 2); ?>
</p>

</div>

</div>

<div class="performance-box">

<h2>Performance</h2>

<p>
<strong>
<?php echo $status; ?>
</strong>
</p>

<p>
Overall Change:
<strong>
<?php echo number_format($performance, 2); ?>%
</strong>
</p>

</div>

<h2 class="section-title">
Daily Stock Prices
</h2>

<div class="table-container">

<table>

<thead>

<tr>
<th>Day</th>
<th>Stock Price</th>
</tr>

</thead>

<tbody>

<?php foreach ($prices as $index => $price): ?>

<tr>

<td>
<?php echo $days[$index]; ?>
</td>

<td>
₹<?php echo number_format($price, 2); ?>
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<div class="info-message">

<p>
Highest price was recorded on
<strong>
<?php echo $days[$highestIndex]; ?>
</strong>.
</p>

<p>
Lowest price was recorded on
<strong>
<?php echo $days[$lowestIndex]; ?>
</strong>.
</p>

</div>

<a href="index.php" class="back-button">
← Enter New Stock Data
</a>

</div>

</div>

</body>

</html>