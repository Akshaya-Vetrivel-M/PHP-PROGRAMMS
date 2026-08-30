<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Music Search and Playlist Analysis</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <div class="card">

            <div class="music-icon">
                ♪
            </div>

            <h1>Music Search</h1>

            <p class="description">
                Search for a song in the playlist and view its
                information.
            </p>

            <form action="process.php" method="POST">

                <div class="form-group">

                    <label for="song_title">
                        Enter Song Title
                    </label>

                    <input
                        type="text"
                        id="song_title"
                        name="song_title"
                        placeholder="Example: Perfect"
                        required
                    >

                </div>

                <button type="submit">
                    Search Song
                </button>

            </form>

            <div class="playlist-info">

                <h3>Available Playlist</h3>

                <p>
                    Search from our collection of songs.
                </p>

                <div class="song-list">

                    <span>Perfect</span>
                    <span>Shape of You</span>
                    <span>Believer</span>
                    <span>Faded</span>
                    <span>Love Yourself</span>

                </div>

            </div>

        </div>

    </div>

</body>

</html>