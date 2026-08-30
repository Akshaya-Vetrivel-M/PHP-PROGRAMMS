<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: index.php");
    exit();

}

/* Get form values */

$campaign = isset($_POST["campaign"]) ? $_POST["campaign"] : "";

$impressions = isset($_POST["impressions"])
    ? $_POST["impressions"]
    : "";

$clicks = isset($_POST["clicks"])
    ? $_POST["clicks"]
    : "";

$conversions = isset($_POST["conversions"])
    ? $_POST["conversions"]
    : "";

$cost = isset($_POST["cost"])
    ? $_POST["cost"]
    : "";

/* Convert values */

$impressions = (int)$impressions;
$clicks = (int)$clicks;
$conversions = (int)$conversions;
$cost = (float)$cost;

/* Store campaign data in an array */

$campaignData = array(
    "Campaign" => $campaign,
    "Impressions" => $impressions,
    "Clicks" => $clicks,
    "Conversions" => $conversions,
    "Cost" => $cost
);

/* Calculate performance indicators */

if ($impressions > 0) {

    $clickRate = ($clicks / $impressions) * 100;

} else {

    $clickRate = 0;

}

if ($clicks > 0) {

    $conversionRate = ($conversions / $clicks) * 100;

} else {

    $conversionRate = 0;

}

if ($conversions > 0) {

    $costPerConversion = $cost / $conversions;

} else {

    $costPerConversion = 0;

}

/* Determine campaign performance */

if ($conversionRate >= 10) {

    $performance = "Excellent";

} elseif ($conversionRate >= 5) {

    $performance = "Good";

} elseif ($conversionRate > 0) {

    $performance = "Needs Improvement";

} else {

    $performance = "No Conversions";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Campaign Analysis Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="result-card">

<h1>Campaign Analysis Report</h1>

<div class="success-message">

<h2>Analysis Completed</h2>

<p>
The digital marketing campaign has been analyzed successfully.
</p>

</div>

<div class="campaign-box">

<h2>Campaign Name</h2>

<p>
<?php echo htmlspecialchars($campaign); ?>
</p>

</div>

<div class="summary-container">

<div class="summary-box">

<h3>Impressions</h3>

<p>
<?php echo $impressions; ?>
</p>

</div>

<div class="summary-box">

<h3>Clicks</h3>

<p>
<?php echo $clicks; ?>
</p>

</div>

<div class="summary-box">

<h3>Conversions</h3>

<p>
<?php echo $conversions; ?>
</p>

</div>

<div class="summary-box">

<h3>Campaign Cost</h3>

<p>
₹<?php echo number_format($cost, 2); ?>
</p>

</div>

</div>

<h2 class="section-title">
Key Performance Indicators
</h2>

<div class="kpi-list">

<div class="kpi-item">

<span>
Click-Through Rate
</span>

<strong>
<?php echo number_format($clickRate, 2); ?>%
</strong>

</div>

<div class="kpi-item">

<span>
Conversion Rate
</span>

<strong>
<?php echo number_format($conversionRate, 2); ?>%
</strong>

</div>

<div class="kpi-item">

<span>
Cost Per Conversion
</span>

<strong>
₹<?php echo number_format($costPerConversion, 2); ?>
</strong>

</div>

</div>

<div class="performance-box">

<h2>Campaign Performance</h2>

<p>
<?php echo $performance; ?>
</p>

</div>

<div class="analysis">

<h2>Summary Report</h2>

<p>
The campaign received
<strong><?php echo $impressions; ?></strong>
impressions.
</p>

<p>
A total of
<strong><?php echo $clicks; ?></strong>
users clicked on the campaign.
</p>

<p>
The campaign generated
<strong><?php echo $conversions; ?></strong>
conversions.
</p>

<p>
The calculated click-through rate is
<strong>
<?php echo number_format($clickRate, 2); ?>%
</strong>.
</p>

<p>
The calculated conversion rate is
<strong>
<?php echo number_format($conversionRate, 2); ?>%
</strong>.
</p>

</div>

<a href="index.php" class="back-button">
&lt;- Analyze Another Campaign
</a>

</div>

</div>

</body>

</html>