<?php
require_once __DIR__ . '/includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
    </script>
</head>

<body>

    <header>
        <h1>Municipal Library</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h2>Welcome to our Library</h2>

            <p>Discover books, explore knowledge
            and become a member of our library.</p>
            <img src="pictures/library.jpg"
            alt="Library interior"
            class="library-image">
        </section>

        <section class="about">
            <h2>About Us</h2>

            <p>Our municipal library provides access
            to books and educational resources.</p>
        </section>
        <section class="location">
    <h2>Find Us</h2>

    <p>Domokou 2, Athens, Greece</p>

    <div id="map"></div>
</section>
    </main>

    <footer>
        <p>Municipal Library | CN5006</p>
    </footer>

    <script src="js/map.js"></script>
</body>
</html>