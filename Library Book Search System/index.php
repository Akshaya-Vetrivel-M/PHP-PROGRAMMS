<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Library Book Search</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Library Book Search</h1>

        <p class="description">
            Enter a book title to check its availability in the library.
        </p>

        <form action="process.php" method="POST">

            <div class="form-group">

                <label for="book">
                    Book Title
                </label>

                <input
                    type="text"
                    id="book"
                    name="book"
                    placeholder="Enter book title"
                    required
                >

            </div>

            <button type="submit">
                Search Book
            </button>

        </form>

    </div>

</div>

</body>

</html>