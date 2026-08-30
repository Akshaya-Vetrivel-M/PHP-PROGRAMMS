<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Player Score Analysis</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Player Score Analysis</h1>

            <p class="description">
                Enter player names and their scores to generate
                a complete score analysis report.
            </p>

            <form action="proces.php" method="POST">

                <!-- Player 1 -->

                <div class="form-group">

                    <label for="player1">
                        Player 1
                    </label>

                    <input
                        type="text"
                        id="player1"
                        name="players[]"
                        placeholder="Enter player name"
                        required
                    >

                    <input
                        type="number"
                        name="scores[]"
                        min="0"
                        max="100"
                        placeholder="Enter score"
                        required
                    >

                </div>

                <!-- Player 2 -->

                <div class="form-group">

                    <label for="player2">
                        Player 2
                    </label>

                    <input
                        type="text"
                        id="player2"
                        name="players[]"
                        placeholder="Enter player name"
                        required
                    >

                    <input
                        type="number"
                        name="scores[]"
                        min="0"
                        max="100"
                        placeholder="Enter score"
                        required
                    >

                </div>

                <!-- Player 3 -->

                <div class="form-group">

                    <label for="player3">
                        Player 3
                    </label>

                    <input
                        type="text"
                        id="player3"
                        name="players[]"
                        placeholder="Enter player name"
                        required
                    >

                    <input
                        type="number"
                        name="scores[]"
                        min="0"
                        max="100"
                        placeholder="Enter score"
                        required
                    >

                </div>

                <!-- Player 4 -->

                <div class="form-group">

                    <label for="player4">
                        Player 4
                    </label>

                    <input
                        type="text"
                        id="player4"
                        name="players[]"
                        placeholder="Enter player name"
                        required
                    >

                    <input
                        type="number"
                        name="scores[]"
                        min="0"
                        max="100"
                        placeholder="Enter score"
                        required
                    >

                </div>

                <!-- Player 5 -->

                <div class="form-group">

                    <label for="player5">
                        Player 5
                    </label>

                    <input
                        type="text"
                        id="player5"
                        name="players[]"
                        placeholder="Enter player name"
                        required
                    >

                    <input
                        type="number"
                        name="scores[]"
                        min="0"
                        max="100"
                        placeholder="Enter score"
                        required
                    >

                </div>

                <button type="submit">
                    Analyze Scores
                </button>

            </form>

        </div>

    </div>

</body>

</html>