<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$product1 = $_POST["product1"];
$price1 = $_POST["price1"];

$product2 = $_POST["product2"];
$price2 = $_POST["price2"];

$product3 = $_POST["product3"];
$price3 = $_POST["price3"];

$product4 = $_POST["product4"];
$price4 = $_POST["price4"];

/* Create product arrays */

$products = array(
    array($product1, $price1),
    array($product2, $price2),
    array($product3, $price3),
    array($product4, $price4)
);

/* Sort products according to price */

for ($i = 0; $i < count($products); $i++) {

    for ($j = $i + 1; $j < count($products); $j++) {

        if ($products[$i][1] > $products[$j][1]) {

            $temp = $products[$i];

            $products[$i] = $products[$j];

            $products[$j] = $temp;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Product Sorting Report</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="result-card">

        <h1>Product Sorting Report</h1>

        <div class="success-message">

            <h2>Products Sorted Successfully</h2>

            <p>
                Products are arranged from lowest price
                to highest price.
            </p>

        </div>

        <h2 class="section-title">
            Sorted Product List
        </h2>

        <div class="product-list">

            <?php

            for ($i = 0; $i < count($products); $i++) {

            ?>

                <div class="product-item">

                    <div class="number">
                        <?php echo $i + 1; ?>
                    </div>

                    <div class="product-details">

                        <h3>
                            <?php echo $products[$i][0]; ?>
                        </h3>

                        <p>
                            Price:
                            <strong>
                                Rs. <?php echo $products[$i][1]; ?>
                            </strong>
                        </p>

                    </div>

                </div>

            <?php

            }

            ?>

        </div>

        <a href="index.php" class="back-button">
            &lt;- Enter New Products
        </a>

    </div>

</div>

</body>

</html>