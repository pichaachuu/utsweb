<?php include 'config.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Visit Banyuwangi</title>
</head>
<body>
    <section id="header">
        <video autoplay muted loop playsinline class="bg-video">
            <source src="properties/video.mp4" type="video/mp4" />
            Your browser does not support video tag.
        </video>
        <div class="container">
            <nav>
                <div class="logo">
                    <a href="index.php" class="logo-link"><h1>BANYUWANGI</h1></a>
                </div>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="destinasi.html">Destinations</a></li>
                </ul>
            </nav>
            <div class="header-content">

                <h1>BANYUWANGI</h1>
                <p>Gateway to East Java's Paradise</p>
                <button class="primary-btn">EXPLORE</button>
            </div>
        </div>
    </section>

    <section id="why-banyuwangi">
        <div class="description">
            <h1>Why Visit Banyuwangi?</h1>
            <p>Banyuwangi offers a rare blend of natural wonders, cultural richness, and adventure. From mystical forests and volcanic blue flames to pristine beaches and vibrant traditions, this eastern tip of Java is a gateway to unforgettable experiences. Whether you're chasing sunrise at Ijen Crater or relaxing on Red Island’s shores, Banyuwangi welcomes you with beauty, warmth, and authenticity.</p>
        </div>
    </section>

    <section id="destination">
        <div class="destination-banner">
            <img src="properties/destination-banner.jpeg" alt="Pulau Tabuhan">
            <div class="destination-content">
                <h2>Local Favorite Destinations in 2025</h2>
                <button onclick="window.location.href='destinasi.html'" class="reccommend-btn">View List</button>
            </div>
        </div>
    </section>

    <section id="reviews">
        <h1>What They Say About Banyuwangi</h1>
        <div class="container">
            <?php
                $sql = 'SELECT
                            "name"      AS "name",
                            "rating"    AS "rating",
                            "description" AS "description"
                        FROM "review"';

                $result = pg_query($conn, $sql);
                if (!$result) {
                    die('Query gagal: ' . pg_last_error($conn));
                }

                if (pg_num_rows($result) > 0) {
                    while ($row = pg_fetch_assoc($result)) {
                        echo "<div class='review-card'>";
                        echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                        echo "<small class='review-info'>Rating: " . htmlspecialchars($row['rating']) . "/5</small>";
                        echo "<p class='review-comment'>" . htmlspecialchars($row['description']) . "</p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='no-review'>Belum ada review saat ini.</p>";
                }

                pg_close($conn);
            ?>
        </div>
    </section>
    

    <footer>
        <p>© 2025 Aaliyah. All rights reserved.</p>
    </footer>

</body>
</html>
