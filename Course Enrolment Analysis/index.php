<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Course Enrolment Analysis</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Course Enrolment Analysis</h1>

            <p class="description">
                Enter the number of students enrolled in each course
                to generate an enrolment analysis report.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">
                    <label for="web_development">
                        Web Development
                    </label>

                    <input
                        type="number"
                        id="web_development"
                        name="web_development"
                        min="0"
                        placeholder="Enter number of students"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="data_science">
                        Data Science
                    </label>

                    <input
                        type="number"
                        id="data_science"
                        name="data_science"
                        min="0"
                        placeholder="Enter number of students"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="cyber_security">
                        Cyber Security
                    </label>

                    <input
                        type="number"
                        id="cyber_security"
                        name="cyber_security"
                        min="0"
                        placeholder="Enter number of students"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="cloud_computing">
                        Cloud Computing
                    </label>

                    <input
                        type="number"
                        id="cloud_computing"
                        name="cloud_computing"
                        min="0"
                        placeholder="Enter number of students"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="artificial_intelligence">
                        Artificial Intelligence
                    </label>

                    <input
                        type="number"
                        id="artificial_intelligence"
                        name="artificial_intelligence"
                        min="0"
                        placeholder="Enter number of students"
                        required
                    >
                </div>

                <button type="submit">
                    Generate Report
                </button>

            </form>

        </div>

    </div>

</body>

</html>