<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Examination Result</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Examination Result</h1>

        <p class="description">
            Enter student details and marks to generate the examination result.
        </p>

        <form action="process.php" method="POST">

            <div class="form-group">

                <label for="name">
                    Student Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter student name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="mark1">
                    Subject 1 Mark
                </label>

                <input
                    type="number"
                    id="mark1"
                    name="mark1"
                    min="0"
                    max="100"
                    placeholder="Enter mark"
                    required
                >

            </div>

            <div class="form-group">

                <label for="mark2">
                    Subject 2 Mark
                </label>

                <input
                    type="number"
                    id="mark2"
                    name="mark2"
                    min="0"
                    max="100"
                    placeholder="Enter mark"
                    required
                >

            </div>

            <div class="form-group">

                <label for="mark3">
                    Subject 3 Mark
                </label>

                <input
                    type="number"
                    id="mark3"
                    name="mark3"
                    min="0"
                    max="100"
                    placeholder="Enter mark"
                    required
                >

            </div>

            <button type="submit">
                Generate Result
            </button>

        </form>

    </div>

</div>

</body>

</html>