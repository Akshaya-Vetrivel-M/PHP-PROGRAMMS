<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Digital Marketing Campaign Analysis</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card">

<h1>Digital Marketing Campaign Analysis</h1>

<p class="description">
Enter campaign data to generate a marketing performance report.
</p>

<form action="process.php" method="POST">

<div class="form-group">

<label for="campaign">
Campaign Name
</label>

<input
    type="text"
    id="campaign"
    name="campaign"
    placeholder="Enter campaign name"
    required
>

</div>

<div class="form-group">

<label for="impressions">
Impressions
</label>

<input
    type="number"
    id="impressions"
    name="impressions"
    min="0"
    placeholder="Enter impressions"
    required
>

</div>

<div class="form-group">

<label for="clicks">
Clicks
</label>

<input
    type="number"
    id="clicks"
    name="clicks"
    min="0"
    placeholder="Enter clicks"
    required
>

</div>

<div class="form-group">

<label for="conversions">
Conversions
</label>

<input
    type="number"
    id="conversions"
    name="conversions"
    min="0"
    placeholder="Enter conversions"
    required
>

</div>

<div class="form-group">

<label for="cost">
Campaign Cost (₹)
</label>

<input
    type="number"
    id="cost"
    name="cost"
    min="0"
    step="0.01"
    placeholder="Enter campaign cost"
    required
>

</div>

<button type="submit">
Generate Campaign Report
</button>

</form>

</div>

</div>

</body>

</html>