<?php
include 'db.php';

/* =========================
   Search and Category Filter
   ========================= */

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$sql = "SELECT * FROM places WHERE 1=1";

$params = [];
$types = "";

if ($search != '') {

    $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ?)";

    $search_value = "%" . $search . "%";

    $params[] = $search_value;
    $params[] = $search_value;
    $params[] = $search_value;

    $types .= "sss";
}

if ($category != '') {

    $sql .= " AND category = ?";

    $params[] = $category;

    $types .= "s";
}

$sql .= " ORDER BY distance_km ASC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();

$result = $stmt->get_result();


/* =========================
   Get Categories
   ========================= */

$category_sql = "SELECT DISTINCT category
                 FROM places
                 WHERE category IS NOT NULL
                 AND category != ''
                 ORDER BY category ASC";

$category_result = $conn->query($category_sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Places - LocalTrip Planner</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        .places-intro {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 35px auto;
        }

        .places-intro h1 {
            margin-bottom: 15px;
        }

        .places-intro p {
            font-size: 17px;
            color: #666;
        }

        .search-filter {
            max-width: 950px;
            margin: 0 auto 35px auto;
        }

        .search-filter form {
            width: 100%;
        }

        .places-grid {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .place-card {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 25px;
            background-color: #ffffff;
            border: 1px solid #e3ebe5;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.07);
            transition: all 0.25s ease;
        }

        .place-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(0, 0, 0, 0.11);
        }

        .place-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
            display: block;
            margin-bottom: 18px;
            background-color: #edf5ef;
        }

        .no-image {
            width: 100%;
            height: 220px;
            background-color: #edf5ef;
            border-radius: 10px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 18px;

            color: #6b8a72;
            font-size: 14px;
            font-weight: 600;
        }

        .place-card h2 {
            color: #176b2c;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .place-card p {
            color: #555;
            margin-bottom: 9px;
            font-size: 15px;
        }

        .place-card strong {
            color: #333;
        }

        .place-category {
            display: inline-block;
            padding: 5px 11px;
            margin-bottom: 12px;
            background-color: #edf7ef;
            color: #176b2c;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .details-button {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 18px;
            background-color: #176b2c;
            color: #ffffff;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            transition: all 0.25s ease;
        }

        .details-button:hover {
            background-color: #21863a;
            transform: translateY(-1px);
        }

        .no-results {
            grid-column: 1 / -1;
            background-color: #ffffff;
            padding: 45px 25px;
            text-align: center;
            border-radius: 12px;
            border: 1px solid #e3ebe5;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .no-results h2 {
            color: #176b2c;
            margin-bottom: 10px;
        }

        .no-results p {
            color: #666;
        }

        @media (max-width: 800px) {

            .places-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 600px) {

            .place-card {
                padding: 20px;
            }

            .place-image,
            .no-image {
                height: 180px;
            }

            .search-filter {
                padding: 18px;
            }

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


    <!-- Main Content -->

    <main>

        <section class="places-intro">

            <h1>Places Near You</h1>

            <p>
                Explore places within 25 km and find a suitable
                location for your one-day trip.
            </p>

        </section>


        <!-- Search and Filter -->

        <section class="search-filter">

            <form method="GET" action="places.php">

                <input
                    type="text"
                    name="search"
                    placeholder="Search places..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <select name="category">

                    <option value="">
                        All Categories
                    </option>

                    <?php

                    if ($category_result && $category_result->num_rows > 0) {

                        while ($cat = $category_result->fetch_assoc()) {

                            $cat_name = $cat['category'];

                    ?>

                            <option
                                value="<?php echo htmlspecialchars($cat_name); ?>"

                                <?php

                                if ($category == $cat_name) {
                                    echo 'selected';
                                }

                                ?>
                            >

                                <?php echo htmlspecialchars($cat_name); ?>

                            </option>

                    <?php

                        }

                    }

                    ?>

                </select>

                <button type="submit">
                    Search
                </button>

                <a
                    href="places.php"
                    class="clear-button"
                >
                    Clear
                </a>

            </form>

        </section>


        <!-- Places Grid -->

        <section class="places-grid">

            <?php

            if ($result && $result->num_rows > 0) {

                while ($place = $result->fetch_assoc()) {

                    $id = intval($place['id']);

                    $name = htmlspecialchars(
                        $place['name'],
                        ENT_QUOTES
                    );

                    $place_category = htmlspecialchars(
                        $place['category'],
                        ENT_QUOTES
                    );

                    $description = htmlspecialchars(
                        $place['description'],
                        ENT_QUOTES
                    );

                    $distance = htmlspecialchars(
                        $place['distance_km'],
                        ENT_QUOTES
                    );

                    $opening = htmlspecialchars(
                        $place['opening_time'],
                        ENT_QUOTES
                    );

                    $closing = htmlspecialchars(
                        $place['closing_time'],
                        ENT_QUOTES
                    );

                    $travel_tips = htmlspecialchars(
                        $place['travel_tips'],
                        ENT_QUOTES
                    );


                    /* =========================
                       Image Path
                       ========================= */

                    $image = isset($place['image'])
                        ? trim($place['image'])
                        : '';

                    $image_path = '';

                    if ($image !== '') {

                        /*
                         Database should contain only
                         the filename, for example:

                         siri-nanda-samadi.jpg
                        */

                        if (
                            strpos($image, 'http://') === 0 ||
                            strpos($image, 'https://') === 0
                        ) {

                            $image_path = $image;

                        } else {

                            /*
                             Add images folder path
                            */

                            $image_path = './images/' . basename($image);

                        }

                    }

            ?>


                    <!-- Single Place Card -->

                    <article class="place-card">


                        <!-- Image -->

                        <?php if ($image_path !== '') { ?>

                            <img
                                src="<?php echo htmlspecialchars($image_path, ENT_QUOTES); ?>"
                                alt="<?php echo $name; ?>"
                                class="place-image"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div
                                class="no-image"
                                style="display:none;"
                            >
                                Image not available
                            </div>

                        <?php } else { ?>

                            <div class="no-image">

                                Place image will be available soon

                            </div>

                        <?php } ?>


                        <!-- Name -->

                        <h2>

                            <?php echo $name; ?>

                        </h2>


                        <!-- Category -->

                        <span class="place-category">

                            <?php echo $place_category; ?>

                        </span>


                        <!-- Description -->

                        <p>

                            <?php echo $description; ?>

                        </p>


                        <!-- Distance -->

                        <p>

                            <strong>Distance:</strong>

                            <?php echo $distance; ?> km

                        </p>


                        <!-- Opening -->

                        <p>

                            <strong>Opening:</strong>

                            <?php echo $opening; ?>

                        </p>


                        <!-- Closing -->

                        <p>

                            <strong>Closing:</strong>

                            <?php echo $closing; ?>

                        </p>


                        <!-- Travel Tips -->

                        <?php if ($travel_tips !== '') { ?>

                            <p>

                                <strong>Travel Tip:</strong>

                                <?php echo $travel_tips; ?>

                            </p>

                        <?php } ?>


                        <!-- View Details -->

                        <a
                            href="place_details.php?id=<?php echo $id; ?>"
                            class="details-button"
                        >

                            View Details

                        </a>


                    </article>


            <?php

                }

            } else {

            ?>


                <!-- No Results -->

                <div class="no-results">

                    <h2>
                        No Places Found
                    </h2>

                    <p>

                        No tourist places match your search.
                        Try another search or clear the filters.

                    </p>

                </div>


            <?php

            }

            ?>

        </section>

    </main>


    <!-- Footer -->

    <footer>

        <p>
            © 2026 LocalTrip Planner
        </p>

    </footer>


</body>

</html>