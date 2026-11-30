<?php
include 'db.php';

$sql = "SELECT * FROM places ORDER BY distance_km ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Map - LocalTrip Planner</title>

    <link rel="stylesheet" href="css/style.css">

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <style>

        #map {
            height: 500px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .map-popup {
            text-align: center;
        }

        .map-popup h3 {
            margin-bottom: 8px;
        }

        .map-popup p {
            margin: 5px 0;
        }

        .map-popup a {
            display: inline-block;
            margin-top: 8px;
            padding: 7px 12px;
            background-color: #1b5e20;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .map-popup a:hover {
            background-color: #2e7d32;
        }

    </style>

</head>

<body>


    <!-- Navigation Bar -->

    <header>

        <h2>LocalTrip Planner</h2>

        <nav>

            <a href="index.php">Home</a>

            <a href="places.php">Places</a>

            <a href="planner.php">Plan My Day</a>

            <a href="map.php">Map</a>

        </nav>

    </header>


    <!-- Map Section -->

    <main>

        <h1>Places Map</h1>

        <p>
            Explore the available tourist places on the map.
            Click on a marker to view more information.
        </p>

        <div id="map"></div>

    </main>


    <!-- Leaflet JavaScript -->

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


    <script>

        const map = L.map('map').setView(
            [7.9148200, 80.5787500],
            12
        );


        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);


        <?php

        if ($result && $result->num_rows > 0) {

            while ($place = $result->fetch_assoc()) {

                $id = intval($place['id']);

                $lat = floatval($place['latitude']);

                $lng = floatval($place['longitude']);

                $name = htmlspecialchars(
                    $place['name'],
                    ENT_QUOTES
                );

                $category = htmlspecialchars(
                    $place['category'],
                    ENT_QUOTES
                );

                $distance = htmlspecialchars(
                    $place['distance_km'],
                    ENT_QUOTES
                );

        ?>

        L.marker([
            <?php echo $lat; ?>,
            <?php echo $lng; ?>
        ])
        .addTo(map)
        .bindPopup(`
            <div class="map-popup">

                <h3>
                    <?php echo $name; ?>
                </h3>

                <p>
                    <strong>Category:</strong>
                    <?php echo $category; ?>
                </p>

                <p>
                    <strong>Distance:</strong>
                    <?php echo $distance; ?> km
                </p>

                <a href="place_details.php?id=<?php echo $id; ?>">
                    View Details
                </a>

            </div>
        `);

        <?php

            }

        }

        ?>

    </script>


    <!-- Footer -->

    <footer>

        <p>© 2026 LocalTrip Planner</p>

    </footer>


</body>

</html>