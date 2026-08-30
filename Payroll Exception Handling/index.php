<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payroll Exception Handling</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <div class="card">

        <h1>Payroll Calculator</h1>

        <p class="description">
            Enter employee salary and working days to calculate
            the daily salary and payroll amount.
        </p>

        <form action="process.php" method="POST">

            <div class="form-group">

                <label for="employee">
                    Employee Name
                </label>

                <input
                    type="text"
                    id="employee"
                    name="employee"
                    placeholder="Enter employee name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="salary">
                    Monthly Salary
                </label>

                <input
                    type="number"
                    id="salary"
                    name="salary"
                    min="0"
                    step="0.01"
                    placeholder="Enter monthly salary"
                    required
                >

            </div>

            <div class="form-group">

                <label for="days">
                    Working Days
                </label>

                <input
                    type="number"
                    id="days"
                    name="days"
                    min="1"
                    max="31"
                    placeholder="Enter working days"
                    required
                >

            </div>

            <div class="form-group">

                <label for="absent">
                    Absent Days
                </label>

                <input
                    type="number"
                    id="absent"
                    name="absent"
                    min="0"
                    max="31"
                    placeholder="Enter absent days"
                    required
                >

            </div>

            <button type="submit">
                Calculate Payroll
            </button>

        </form>

    </div>

</div>

</body>

</html>