<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Product Sorting Application</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Product Sorting Application</h1>

        <p class="description">
            Enter product details and sort the products
            according to their prices.
        </p>

        <form action="process.php" method="POST">

            <div class="form-group">

                <label for="product1">
                    Product 1 Name
                </label>

                <input
                    type="text"
                    id="product1"
                    name="product1"
                    placeholder="Enter product name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="price1">
                    Product 1 Price
                </label>

                <input
                    type="number"
                    id="price1"
                    name="price1"
                    min="0"
                    step="0.01"
                    placeholder="Enter price"
                    required
                >

            </div>

            <div class="form-group">

                <label for="product2">
                    Product 2 Name
                </label>

                <input
                    type="text"
                    id="product2"
                    name="product2"
                    placeholder="Enter product name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="price2">
                    Product 2 Price
                </label>

                <input
                    type="number"
                    id="price2"
                    name="price2"
                    min="0"
                    step="0.01"
                    placeholder="Enter price"
                    required
                >

            </div>

            <div class="form-group">

                <label for="product3">
                    Product 3 Name
                </label>

                <input
                    type="text"
                    id="product3"
                    name="product3"
                    placeholder="Enter product name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="price3">
                    Product 3 Price
                </label>

                <input
                    type="number"
                    id="price3"
                    name="price3"
                    min="0"
                    step="0.01"
                    placeholder="Enter price"
                    required
                >

            </div>

            <div class="form-group">

                <label for="product4">
                    Product 4 Name
                </label>

                <input
                    type="text"
                    id="product4"
                    name="product4"
                    placeholder="Enter product name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="price4">
                    Product 4 Price
                </label>

                <input
                    type="number"
                    id="price4"
                    name="price4"
                    min="0"
                    step="0.01"
                    placeholder="Enter price"
                    required
                >

            </div>

            <button type="submit">
                Sort Products
            </button>

        </form>

    </div>

</div>

</body>

</html>