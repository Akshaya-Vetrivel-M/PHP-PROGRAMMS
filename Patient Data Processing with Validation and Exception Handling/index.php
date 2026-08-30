<!DOCTYPE html>
<html>

<head>

    <title>Patient Data</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Patient Data Processing</h1>

        <form action="process.php" method="post">

            <label>Patient Name</label>
            <input type="text" name="name" required>

            <label>Patient Age</label>
            <input type="number" name="age" required>

            <label>Phone Number</label>
            <input type="text" name="phone" required>

            <label>Disease</label>
            <input type="text" name="disease" required>

            <button type="submit">
                Process Patient Data
            </button>

        </form>

    </div>

</div>

</body>

</html>