<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Customer Information Validation</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Customer Information Validation</h1>

            <p class="description">
                Enter customer details to validate the information
                using regular expressions.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">

                    <label for="name">
                        Customer Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter customer name"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        placeholder="Enter 10-digit phone number"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="email">
                        Email ID
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter email address"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="account">
                        Account Number
                    </label>

                    <input
                        type="text"
                        id="account"
                        name="account"
                        placeholder="Enter 10-digit account number"
                        required
                    >

                </div>

                <button type="submit">
                    Validate Customer
                </button>

            </form>

        </div>

    </div>

</body>

</html>