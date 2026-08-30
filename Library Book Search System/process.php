<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: index.php");
    exit();

}

$book = $_POST["book"];

/* Library book collection */

$books = array(
    "The Alchemist",
    "Wings of Fire",
    "Harry Potter",
    "The Hobbit",
    "Pride and Prejudice",
    "The Great Gatsby",
    "Atomic Habits",
    "Rich Dad Poor Dad"
);

/* Remove extra spaces */

$book = trim($book);

/* Search for the book */

if (in_array($book, $books)) {

    $status = "Available";
    $message = "The requested book is available in the library.";

} else {

    $status = "Not Available";
    $message = "The requested book is not available in the library.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Search Result</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="result-card">

<h1>Library Search Result</h1>

<?php

if ($status == "Available") {

?>

<div class="success-message">

<h2>Book Available</h2>

<p>
<?php echo $message; ?>
</p>

</div>

<?php

} else {

?>

<div class="error-message">

<h2>Book Not Available</h2>

<p>
<?php echo $message; ?>
</p>

</div>

<?php

}

?>

<div class="search-box">

<h2>Requested Book</h2>

<p>
<?php echo htmlspecialchars($book); ?>
</p>

</div>

<h2 class="section-title">
Books in Library
</h2>

<div class="book-list">

<?php

$count = 1;

foreach ($books as $bookName) {

?>

<div class="book-item">

<span class="number">
<?php echo $count; ?>
</span>

<span class="book-name">
<?php echo $bookName; ?>
</span>

</div>

<?php

$count++;

}

?>

</div>

<a href="index.php" class="back-button">
&lt;- Search Another Book
</a>

</div>

</div>

</body>

</html>