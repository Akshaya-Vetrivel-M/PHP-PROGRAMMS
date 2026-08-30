<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Stock Performance Analysis</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card">

<h1>Stock Performance Analysis</h1>

<p class="description">
    Enter stock prices for five trading periods to
    generate an analytical report.
</p>

<form action="process.php" method="POST">

<div class="form-group">

<label>Day 1 Stock Price</label>

<input
    type="number"
    name="prices[]"
    min="0"
    step="0.01"
    placeholder="Enter stock price"
    required
>

</div>

<div class="form-group">

<label>Day 2 Stock Price</label>

<input
    type="number"
    name="prices[]"
    min="0"
    step="0.01"
    placeholder="Enter stock price"
    required
>

</div>

<div class="form-group">

<label>Day 3 Stock Price</label>

<input
    type="number"
    name="prices[]"
    min="0"
    step="0.01"
    placeholder="Enter stock price"
    required
>

</div>

<div class="form-group">

<label>Day 4 Stock Price</label>

<input
    type="number"
    name="prices[]"
    min="0"
    step="0.01"
    placeholder="Enter stock price"
    required
>

</div>

<div class="form-group">

<label>Day 5 Stock Price</label>

<input
    type="number"
    name="prices[]"
    min="0"
    step="0.01"
    placeholder="Enter stock price"
    required
>

</div>

<button type="submit">
    Generate Stock Report
</button>

</form>

</div>

</div>

</body>

</html>