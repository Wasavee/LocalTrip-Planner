<?php
include 'db.php';

/* =========================
   Validate Place ID
   ========================= */

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid place ID.");
}

$id = intval($_GET['id']);


/* =========================
   Get Place Details
   ========================= */

$sql = "SELECT * FROM places WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Place not found.");
}

$place = $result->fetch_assoc();


/* =========================
   Safe Values
   ========================= */

$name = htmlspecialchars($place['name'], ENT_QUOTES);

$category = htmlspecialchars($place['category'], ENT_QUOTES);

$description = htmlspecialchars($place['description'], ENT_QUOTES);

$distance = htmlspecialchars($place['distance_km'], ENT_QUOTES);

$opening_time = htmlspecialchars($place['opening_time'], ENT_QUOTES);

$closing_time = htmlspecialchars($place['closing_time'], ENT_QUOTES);

$travel_tips = htmlspecialchars($place['travel_tips'], ENT_QUOTES);

$latitude = htmlspecialchars($place['latitude'], ENT_QUOTES);

$longitude = htmlspecialchars($place['longitude'], ENT_QUOTES);


/* =========================
   Image Path
   ========================= */

$image = isset($place['image'])
    ? trim($place['image'])
    : '';

$image_path = '';

if ($image !== '') {

    if (
        strpos($image, 'images/') === 0 ||
        strpos($image, 'http://') === 0 ||
        strpos($image, 'https://') === 0
    ) {

        $image_path = $image;

    } else {

        $image_path = 'images/' . $image;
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

    <title>
        <?php echo $name; ?> - LocalTrip Planner
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

    <style>

        /* =========================
           Details Container
           ========================= */

        .details-container {
            max-width: 950px;
            margin: 0 auto;
        }


        /* =========================
           Details Card
           ========================= */

        .details-card {
            background-color: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #e3ebe5;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }


        /* =========================
           Place Image
           ========================= */

        .details-image {
            width: 100%;
            height: 380px;
            object-fit: cover;
            display: block;
        }


        /* =========================
           No Image
           ========================= */

        .details-no-image {
            width: 100%;
            height: 250px;

            background-color: #edf7ef;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #6b8a72;
            font-weight: bold;
        }


        /* =========================
           Details Content
           ========================= */

        .details-content {
            padding: 35px;
        }

        .details-content h1 {
            text-align: left;
            margin-bottom: 12px;
            color: #176b2c;
        }


        /* =========================
           Category
           ========================= */

        .details-category {
            display: inline-block;

            padding: 6px 13px;

            background-color: #edf7ef;
            color: #176b2c;

            border-radius: 20px;

            font-size: 14px;
            font-weight: bold;

            margin-bottom: 25px;
        }


        /* =========================
           Information Grid
           ========================= */

        .details-info-grid {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 15px;

            margin: 25px 0;
        }

        .info-box {
            background-color: #f8faf8;

            border: 1px solid #e3ebe5;

            padding: 17px;

            border-radius: 9px;
        }

        .info-box strong {
            display: block;

            color: #176b2c;

            margin-bottom: 5px;
        }

        .info-box span {
            color: #555;
        }


        /* =========================
           Details Sections
           ========================= */

        .details-section {
            margin-top: 25px;
        }

        .details-section h2 {
            color: #176b2c;

            margin-bottom: 10px;

            font-size: 21px;
        }

        .details-section p {
            color: #555;

            line-height: 1.8;
        }


        /* =========================
           Location
           ========================= */

        .location-box {
            background-color: #f8faf8;

            padding: 18px;

            border-radius: 9px;

            border: 1px solid #e3ebe5;
        }


        /* =========================
           Back Button
           ========================= */

        .back-area {
            margin-top: 25px;
        }

        .back-button {
            display: inline-block;

            padding: 11px 20px;

            background-color: #176b2c;

            color: #ffffff;

            text-decoration: none;

            border-radius: 7px;

            font-weight: bold;

            transition: 0.2s ease;
        }

        .back-button:hover {
            background-color: #21863a;

            transform: translateY(-1px);
        }


        /* =========================
           Map Button
           ========================= */

        .map-button {
            display: inline-block;

            margin-left: 8px;

            padding: 11px 20px;

            background-color: #2e7d32;

            color: #ffffff;

            text-decoration: none;

            border-radius: 7px;

            font-weight: bold;
        }

        .map-button:hover {
            background-color: #388e3c;
        }


        /* =========================
           Responsive Design
           ========================= */

        @media (max-width: 700px) {

            .details-image {
                height: 250px;
            }

            .details-content {
                padding: 22px;
            }

            .details-info-grid {
                grid-template-columns: 1fr;
            }

            .details-content h1 {
                font-size: 30px;
            }

            .map-button {
                margin-left: 0;
                margin-top: 10px;
            }

        }

    </style>

</head>


<body>


    <!-- =========================
         Navigation
         ========================= -->

    <header>

        <h2>LocalTrip Planner</h2>

        <nav>

            <a href="index.php">Home</a>

            <a href="places.php">Places</a>

            <a href="planner.php">Plan My Day</a>

            <a href="map.php">Map</a>

        </nav>

    </header>


    <!-- =========================
         Main Content
         ========================= -->

    <main>

        <div class="details-container">

            <div class="details-card">


                <!-- =========================
                     Image
                     ========================= -->

                <?php if ($image_path !== '') { ?>

                    <img
                        src="<?php echo htmlspecialchars($image_path, ENT_QUOTES); ?>"
                        alt="<?php echo $name; ?>"
                        class="details-image"
                    >

                <?php } else { ?>

                    <div class="details-no-image">

                        Place image will be available soon

                    </div>

                <?php } ?>


                <!-- =========================
                     Details Content
                     ========================= -->

                <div class="details-content">


                    <h1>
                        <?php echo $name; ?>
                    </h1>


                    <span class="details-category">

                        <?php echo $category; ?>

                    </span>


                    <!-- =========================
                         Information
                         ========================= -->

                    <div class="details-info-grid">


                        <div class="info-box">

                            <strong>
                                Distance
                            </strong>

                            <span>
                                <?php echo $distance; ?> km
                            </span>

                        </div>


                        <div class="info-box">

                            <strong>
                                Opening Time
                            </strong>

                            <span>
                                <?php echo $opening_time; ?>
                            </span>

                        </div>


                        <div class="info-box">

                            <strong>
                                Closing Time
                            </strong>

                            <span>
                                <?php echo $closing_time; ?>
                            </span>

                        </div>


                        <div class="info-box">

                            <strong>
                                Category
                            </strong>

                            <span>
                                <?php echo $category; ?>
                            </span>

                        </div>


                    </div>


                    <!-- =========================
                         Description
                         ========================= -->

                    <section class="details-section">

                        <h2>
                            About This Place
                        </h2>

                        <p>
                            <?php echo $description; ?>
                        </p>

                    </section>


                    <!-- =========================
                         Travel Tips
                         ========================= -->

                    <?php if ($travel_tips !== '') { ?>

                        <section class="details-section">

                            <h2>
                                Travel Tips
                            </h2>

                            <p>
                                <?php echo $travel_tips; ?>
                            </p>

                        </section>

                    <?php } ?>


                    <!-- =========================
                         Location
                         ========================= -->

                    <section class="details-section">

                        <h2>
                            Location
                        </h2>


                        <div class="location-box">

                            <p>

                                <strong>
                                    Latitude:
                                </strong>

                                <?php echo $latitude; ?>

                            </p>


                            <p>

                                <strong>
                                    Longitude:
                                </strong>

                                <?php echo $longitude; ?>

                            </p>

                        </div>

                    </section>


                    <!-- =========================
                         Buttons
                         ========================= -->

                    <div class="back-area">

                        <a
                            href="places.php"
                            class="back-button"
                        >
                            ← Back to Places
                        </a>


                        <a
                            href="map.php"
                            class="map-button"
                        >
                            View on Map
                        </a>

                    </div>


                </div>

            </div>

        </div>

    </main>


    <!-- =========================
         Footer
         ========================= -->

    <footer>

        <p>
            © 2026 LocalTrip Planner
        </p>

    </footer>


</body>

</html>