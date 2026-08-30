<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit();

}

$sales = $_POST["sales"] ?? [];

$sales = array_map("floatval", $sales);

$months = [
    "January",
    "February",
    "March",
    "April",
    "May"
];

$totalSales = array_sum($sales);

$highestSales = max($sales);

$lowestSales = min($sales);

$highestIndex = array_search(
    $highestSales,
    $sales
);

$lowestIndex = array_search(
    $lowestSales,
    $sales
);

$growth = [];

for ($i = 1; $i < count($sales); $i++) {

    if ($sales[$i - 1] > 0) {

        $growth[$i] =
            (($sales[$i] - $sales[$i - 1])
            / $sales[$i - 1]) * 100;

    } else {

        $growth[$i] = 0;

    }
}

$increases = 0;
$decreases = 0;

foreach ($growth as $value) {

    if ($value > 0) {

        $increases++;

    } elseif ($value < 0) {

        $decreases++;

    }

}

if ($increases > $decreases) {

    $trend = "Overall Upward Trend";

} elseif ($decreases > $increases) {

    $trend = "Overall Downward Trend";

} else {

    $trend = "Stable or Mixed Trend";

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

    <title>Sales Analysis Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="result-card">

<h1>Sales Analysis Report</h1>

<div class="summary-container">

    <div class="summary-box">
        <h3>Total Sales</h3>
        <p>
            ₹<?php echo number_format($totalSales, 2); ?>
        </p>
    </div>

    <div class="summary-box">
        <h3>Highest Sales</h3>
        <p>
            ₹<?php echo number_format($highestSales, 2); ?>
        </p>
    </div>

    <div class="summary-box">
        <h3>Lowest Sales</h3>
        <p>
            ₹<?php echo number_format($lowestSales, 2); ?>
        </p>
    </div>

</div>

<div class="trend-box">

    <h2>Sales Trend</h2>

    <p>
        <strong><?php echo $trend; ?></strong>
    </p>

</div>

<h2 class="section-title">
    Monthly Sales Analysis
</h2>

<div class="table-container">

<table>

<thead>

<tr>
    <th>Month</th>
    <th>Sales</th>
    <th>Growth</th>
</tr>

</thead>

<tbody>

<?php foreach ($sales as $index => $value): ?>

<tr>

<td>
    <?php echo $months[$index]; ?>
</td>

<td>
    ₹<?php echo number_format($value, 2); ?>
</td>

<td>

<?php

if ($index == 0) {

    echo "N/A";

} else {

    echo number_format(
        $growth[$index],
        2
    ) . "%";

}

?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<div class="info-message">

<p>
Highest sales were recorded in
<strong>
<?php echo $months[$highestIndex]; ?>
</strong>.
</p>

<p>
Lowest sales were recorded in
<strong>
<?php echo $months[$lowestIndex]; ?>
</strong>.
</p>

</div>

<a href="index.php" class="back-button">
    ← Enter New Sales Data
</a>

</div>

</div>

</body>

</html>