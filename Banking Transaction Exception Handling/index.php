<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Banking Transaction Processing</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card">

<h1>Banking Transaction</h1>

<p class="description">
    Enter transaction details to calculate the
    transaction amount per account safely.
</p>

<form action="process.php" method="POST">

<div class="form-group">

<label for="balance">
Account Balance
</label>

<input
    type="number"
    id="balance"
    name="balance"
    step="0.01"
    placeholder="Enter account balance"
    required
>

</div>

<div class="form-group">

<label for="transactions">
Number of Transactions
</label>

<input
    type="number"
    id="transactions"
    name="transactions"
    placeholder="Enter number of transactions"
    required
>

</div>

<button type="submit">
    Process Transaction
</button>

</form>

</div>

</div>

</body>

</html>