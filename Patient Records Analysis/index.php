<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Patient Records Analysis</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Patient Records Analysis</h1>

            <p class="description">
                Enter the number of patients and average age for each
                department to generate the patient analysis report.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">
                    <label for="cardiology_count">
                        Cardiology - Patient Count
                    </label>

                    <input
                        type="number"
                        id="cardiology_count"
                        name="cardiology_count"
                        min="0"
                        placeholder="Enter patient count"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="cardiology_age">
                        Cardiology - Total Age
                    </label>

                    <input
                        type="number"
                        id="cardiology_age"
                        name="cardiology_age"
                        min="0"
                        placeholder="Enter total age"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="neurology_count">
                        Neurology - Patient Count
                    </label>

                    <input
                        type="number"
                        id="neurology_count"
                        name="neurology_count"
                        min="0"
                        placeholder="Enter patient count"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="neurology_age">
                        Neurology - Total Age
                    </label>

                    <input
                        type="number"
                        id="neurology_age"
                        name="neurology_age"
                        min="0"
                        placeholder="Enter total age"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="orthopedic_count">
                        Orthopedics - Patient Count
                    </label>

                    <input
                        type="number"
                        id="orthopedic_count"
                        name="orthopedic_count"
                        min="0"
                        placeholder="Enter patient count"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="orthopedic_age">
                        Orthopedics - Total Age
                    </label>

                    <input
                        type="number"
                        id="orthopedic_age"
                        name="orthopedic_age"
                        min="0"
                        placeholder="Enter total age"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="general_count">
                        General Medicine - Patient Count
                    </label>

                    <input
                        type="number"
                        id="general_count"
                        name="general_count"
                        min="0"
                        placeholder="Enter patient count"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="general_age">
                        General Medicine - Total Age
                    </label>

                    <input
                        type="number"
                        id="general_age"
                        name="general_age"
                        min="0"
                        placeholder="Enter total age"
                        required
                    >
                </div>

                <button type="submit">
                    Generate Patient Report
                </button>

            </form>

        </div>

    </div>

</body>

</html>