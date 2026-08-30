<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Customer Support Queue</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Customer Support Queue</h1>

            <p class="description">
                Enter customer requests to simulate a
                First-In-First-Out support queue.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">

                    <label for="customer1">
                        Customer 1
                    </label>

                    <input
                        type="text"
                        id="customer1"
                        name="customers[]"
                        placeholder="Enter customer request"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="customer2">
                        Customer 2
                    </label>

                    <input
                        type="text"
                        id="customer2"
                        name="customers[]"
                        placeholder="Enter customer request"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="customer3">
                        Customer 3
                    </label>

                    <input
                        type="text"
                        id="customer3"
                        name="customers[]"
                        placeholder="Enter customer request"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="customer4">
                        Customer 4
                    </label>

                    <input
                        type="text"
                        id="customer4"
                        name="customers[]"
                        placeholder="Enter customer request"
                        required
                    >

                </div>

                <button type="submit">
                    Process Queue
                </button>

            </form>

        </div>

    </div>

</body>

</html>