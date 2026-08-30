<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Placement Statistics</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card">

<h1>Student Placement Statistics</h1>

<p class="description">
Enter the placement details of students to generate a placement report.
</p>

<form action="process.php" method="POST">

<div class="form-group">

<label for="student1">
Student 1 Name
</label>

<input
    type="text"
    id="student1"
    name="student1"
    placeholder="Enter student name"
    required
>

</div>

<div class="form-group">

<label for="package1">
Student 1 Package (LPA)
</label>

<input
    type="number"
    id="package1"
    name="package1"
    step="0.01"
    min="0"
    placeholder="Enter package"
    required
>

</div>

<div class="form-group">

<label for="student2">
Student 2 Name
</label>

<input
    type="text"
    id="student2"
    name="student2"
    placeholder="Enter student name"
    required
>

</div>

<div class="form-group">

<label for="package2">
Student 2 Package (LPA)
</label>

<input
    type="number"
    id="package2"
    name="package2"
    step="0.01"
    min="0"
    placeholder="Enter package"
    required
>

</div>

<div class="form-group">

<label for="student3">
Student 3 Name
</label>

<input
    type="text"
    id="student3"
    name="student3"
    placeholder="Enter student name"
    required
>

</div>

<div class="form-group">

<label for="package3">
Student 3 Package (LPA)
</label>

<input
    type="number"
    id="package3"
    name="package3"
    step="0.01"
    min="0"
    placeholder="Enter package"
    required
>

</div>

<div class="form-group">

<label for="student4">
Student 4 Name
</label>

<input
    type="text"
    id="student4"
    name="student4"
    placeholder="Enter student name"
    required
>

</div>

<div class="form-group">

<label for="package4">
Student 4 Package (LPA)
</label>

<input
    type="number"
    id="package4"
    name="package4"
    step="0.01"
    min="0"
    placeholder="Enter package"
    required
>

</div>

<button type="submit">
Generate Placement Report
</button>

</form>

</div>

</div>

</body>

</html>