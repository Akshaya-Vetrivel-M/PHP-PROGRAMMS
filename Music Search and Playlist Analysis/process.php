

<?php

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit();

}


// Get the requested song title
$searchTitle = trim($_POST["song_title"] ?? "");


// Store song information in an array
$playlist = [

    [
        "title" => "Perfect",
        "artist" => "Ed Sheeran",
        "album" => "Divide",
        "genre" => "Pop",
        "duration" => "4:23"
    ],

    [
        "title" => "Shape of You",
        "artist" => "Ed Sheeran",
        "album" => "Divide",
        "genre" => "Pop",
        "duration" => "3:53"
    ],

    [
        "title" => "Believer",
        "artist" => "Imagine Dragons",
        "album" => "Evolve",
        "genre" => "Rock",
        "duration" => "3:24"
    ],

    [
        "title" => "Faded",
        "artist" => "Alan Walker",
        "album" => "Different World",
        "genre" => "Electronic",
        "duration" => "3:32"
    ],

    [
        "title" => "Love Yourself",
        "artist" => "Justin Bieber",
        "album" => "Purpose",
        "genre" => "Pop",
        "duration" => "3:53"
    ],

    [
        "title" => "Counting Stars",
        "artist" => "OneRepublic",
        "album" => "Native",
        "genre" => "Pop Rock",
        "duration" => "4:17"
    ],

    [
        "title" => "Hymn for the Weekend",
        "artist" => "Coldplay",
        "album" => "A Head Full of Dreams",
        "genre" => "Alternative",
        "duration" => "4:18"
    ]

];


// Count total songs
$totalSongs = count($playlist);


// Search result
$foundSong = null;


// Validate search input
if ($searchTitle !== "") {

    foreach ($playlist as $song) {

        if (
            strtolower($song["title"]) ===
            strtolower($searchTitle)
        ) {

            $foundSong = $song;

            break;

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Music Search Result</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="result-card">

            <div class="music-icon">
                ♪
            </div>

            <h1>Music Search Result</h1>


            <?php if ($foundSong !== null): ?>

                <div class="success-message">

                    <h2>✓ Song Found</h2>

                    <p>
                        The requested song is available
                        in the playlist.
                    </p>

                </div>


                <div class="song-details">

                    <h2>
                        <?php
                        echo htmlspecialchars(
                            $foundSong["title"]
                        );
                        ?>
                    </h2>

                    <div class="detail-row">

                        <span>Artist</span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $foundSong["artist"]
                            );
                            ?>
                        </strong>

                    </div>


                    <div class="detail-row">

                        <span>Album</span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $foundSong["album"]
                            );
                            ?>
                        </strong>

                    </div>


                    <div class="detail-row">

                        <span>Genre</span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $foundSong["genre"]
                            );
                            ?>
                        </strong>

                    </div>


                    <div class="detail-row">

                        <span>Duration</span>

                        <strong>
                            <?php
                            echo htmlspecialchars(
                                $foundSong["duration"]
                            );
                            ?>
                        </strong>

                    </div>

                </div>


            <?php else: ?>

                <div class="error-message">

                    <h2>✗ Song Not Found</h2>

                    <p>
                        Sorry, the requested song is not
                        available in the playlist.
                    </p>

                    <p>
                        Please check the song title and
                        try again.
                    </p>

                </div>

            <?php endif; ?>


            <!-- Playlist Statistics -->

            <div class="playlist-statistics">

                <h2>Playlist Statistics</h2>

                <div class="stat-box">

                    <span>Total Songs</span>

                    <strong>
                        <?php echo $totalSongs; ?>
                    </strong>

                </div>

            </div>


            <!-- Playlist -->

            <div class="playlist">

                <h2>Available Songs</h2>

                <ul>

                    <?php foreach ($playlist as $song): ?>

                        <li>

                            <span>
                                <?php
                                echo htmlspecialchars(
                                    $song["title"]
                                );
                                ?>
                            </span>

                            <small>
                                <?php
                                echo htmlspecialchars(
                                    $song["artist"]
                                );
                                ?>
                            </small>

                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>


            <a href="index.php" class="back-button">
                ← Search Another Song
            </a>

        </div>

    </div>

</body>

</html>