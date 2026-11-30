<?php
include 'db.php';

/* =========================
   Selected Places
   ========================= */

$selected_places = [];
$total_distance = 0;
$selected_count = 0;

if (isset($_GET['places']) && !empty($_GET['places'])) {

    $place_ids = $_GET['places'];

    if (!is_array($place_ids)) {
        $place_ids = [$place_ids];
    }

    $place_ids = array_map('intval', $place_ids);

    $place_ids = array_filter($place_ids, function ($id) {
        return $id > 0;
    });

    $place_ids = array_unique($place_ids);

    if (!empty($place_ids)) {

        $ids = implode(',', $place_ids);

        $sql = "SELECT * FROM places
                WHERE id IN ($ids)
                ORDER BY distance_km ASC";

        $plan_result = $conn->query($sql);

        if ($plan_result && $plan_result->num_rows > 0) {

            while ($place = $plan_result->fetch_assoc()) {

                $selected_places[] = $place;

                $total_distance += (float)$place['distance_km'];
            }

            $selected_count = count($selected_places);
        }
    }
}


/* =========================
   Get All Places
   ========================= */

$sql = "SELECT * FROM places ORDER BY distance_km ASC";

$result = $conn->query($sql);


/* =========================
   Selected ID List
   ========================= */

$selected_ids = [];

if (isset($_GET['places']) && is_array($_GET['places'])) {

    $selected_ids = array_map(
        'intval',
        $_GET['places']
    );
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

    <title>Plan My Day - LocalTrip Planner</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

    <style>

        /* =========================
           Page Introduction
           ========================= */

        .planner-intro {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 35px auto;
        }

        .planner-intro h1 {
            margin-bottom: 15px;
        }

        .planner-intro p {
            color: #666;
            font-size: 17px;
        }


        /* =========================
           Selection Section
           ========================= */

        .selection-box {
            max-width: 950px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e3ebe5;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.07);
        }

        .selection-box h2 {
            margin-bottom: 8px;
        }

        .selection-description {
            color: #666;
            margin-bottom: 20px;
        }


        /* =========================
           Planner Place
           ========================= */

        .planner-place {
            width: 100%;
            max-width: none;
            margin: 12px 0;
            padding: 16px 18px;
            background: #f9fbfa;
            border: 1px solid #e1e9e3;
            border-radius: 9px;
            box-shadow: none;
            transition: all 0.2s ease;
        }

        .planner-place:hover {
            background: #f0f8f2;
            border-color: #b9d5bf;
        }

        .planner-place label {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            width: 100%;
        }

        .planner-place input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: #176b2c;
            transform: none;
        }

        .place-select-name {
            flex: 1;
            font-weight: bold;
            color: #333;
        }

        .place-distance {
            color: #176b2c;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }


        /* =========================
           Create Plan Button
           ========================= */

        .create-plan-area {
            text-align: center;
            margin-top: 25px;
        }

        .create-plan-button {
            padding: 13px 26px;
            font-size: 16px;
            border-radius: 8px;
        }


        /* =========================
           Plan Result
           ========================= */

        .plan-result {
            max-width: 1100px;
            margin: 45px auto 0 auto;
        }

        .plan-heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .plan-heading h2 {
            color: #176b2c;
            margin-bottom: 8px;
        }

        .plan-heading p {
            color: #666;
        }


        /* =========================
           Summary
           ========================= */

        .planner-summary {
            max-width: 800px;
            margin: 0 auto 30px auto;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .summary-box {
            background: #ffffff;
            padding: 22px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e3ebe5;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .summary-box h3 {
            color: #176b2c;
            margin-bottom: 8px;
        }

        .summary-box p {
            font-size: 26px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }


        /* =========================
           Schedule
           ========================= */

        .schedule-list {
            max-width: 850px;
            margin: 0 auto;
        }

        .schedule-item {
            width: 100%;
            margin: 18px 0;
            background: #ffffff;
            padding: 23px;
            border-radius: 12px;
            border: 1px solid #e3ebe5;
            border-left: 5px solid #176b2c;
            box-shadow: 0 4px 13px rgba(0, 0, 0, 0.07);
        }

        .schedule-header {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 15px;
        }

        .schedule-number {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            background-color: #176b2c;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .schedule-header h3 {
            margin: 0;
            color: #176b2c;
            font-size: 20px;
        }

        .schedule-time {
            display: inline-block;
            background-color: #edf7ef;
            color: #176b2c;
            padding: 7px 12px;
            border-radius: 6px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        .schedule-item p {
            color: #555;
            margin: 8px 0;
        }

        .schedule-item strong {
            color: #333;
        }


        /* =========================
           Empty Message
           ========================= */

        .empty-message {
            max-width: 800px;
            margin: 25px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e3ebe5;
            color: #666;
        }


        /* =========================
           Responsive Design
           ========================= */

        @media (max-width: 700px) {

            .planner-summary {
                grid-template-columns: 1fr;
            }

            .selection-box {
                padding: 20px;
            }

            .planner-place label {
                align-items: flex-start;
            }

            .place-distance {
                font-size: 13px;
            }

            .schedule-item {
                padding: 20px;
            }

        }

    </style>

</head>


<body>


    <!-- =========================
         Navigation Bar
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


        <!-- Introduction -->

        <section class="planner-intro">

            <h1>Plan My Day</h1>

            <p>
                Select the places you would like to visit
                during your one-day trip.
            </p>

        </section>


        <!-- =========================
             Place Selection
             ========================= -->

        <section class="selection-box">

            <h2>
                Select Places
            </h2>

            <p class="selection-description">
                Choose one or more tourist places to create
                a suggested one-day visit plan.
            </p>


            <form
                method="GET"
                action="planner.php"
            >


                <?php

                if ($result && $result->num_rows > 0) {

                    while ($place = $result->fetch_assoc()) {

                        $place_id = intval($place['id']);

                        $place_name = htmlspecialchars(
                            $place['name'],
                            ENT_QUOTES
                        );

                        $place_distance = htmlspecialchars(
                            $place['distance_km'],
                            ENT_QUOTES
                        );

                        $checked = in_array(
                            $place_id,
                            $selected_ids
                        ) ? 'checked' : '';

                ?>


                    <div class="planner-place">

                        <label>


                            <input
                                type="checkbox"
                                name="places[]"
                                value="<?php echo $place_id; ?>"
                                <?php echo $checked; ?>
                            >


                            <span class="place-select-name">

                                <?php echo $place_name; ?>

                            </span>


                            <span class="place-distance">

                                <?php echo $place_distance; ?> km

                            </span>


                        </label>

                    </div>


                <?php

                    }

                } else {

                ?>

                    <div class="empty-message">

                        No tourist places are currently available.

                    </div>

                <?php

                }

                ?>


                <!-- Create Plan -->

                <div class="create-plan-area">

                    <button
                        type="submit"
                        class="create-plan-button"
                    >
                        Create My Day Plan
                    </button>

                </div>


            </form>

        </section>


        <!-- =========================
             Generated Plan
             ========================= -->

        <?php if (!empty($selected_places)) { ?>


            <section class="plan-result">


                <div class="plan-heading">

                    <h2>
                        My One-Day Visit Plan
                    </h2>

                    <p>
                        Suggested visit order based on
                        the selected places and their distance.
                    </p>

                </div>


                <!-- Summary -->

                <div class="planner-summary">


                    <div class="summary-box">

                        <h3>
                            Selected Places
                        </h3>

                        <p>
                            <?php echo $selected_count; ?>
                        </p>

                    </div>


                    <div class="summary-box">

                        <h3>
                            Total Distance
                        </h3>

                        <p>
                            <?php
                            echo number_format(
                                $total_distance,
                                2
                            );
                            ?>
                            km
                        </p>

                    </div>


                </div>


                <!-- Schedule -->

                <div class="schedule-list">

                    <?php

                    $number = 1;

                    $start_hours = 8;

                    foreach ($selected_places as $place) {

                        $start_time = date(
                            "h:i A",
                            strtotime(
                                $start_hours . ":00"
                            )
                        );

                        $end_hours = $start_hours + 2;

                        $end_time = date(
                            "h:i A",
                            strtotime(
                                $end_hours . ":00"
                            )
                        );

                        $place_name = htmlspecialchars(
                            $place['name'],
                            ENT_QUOTES
                        );

                        $place_category = htmlspecialchars(
                            $place['category'],
                            ENT_QUOTES
                        );

                        $place_distance = htmlspecialchars(
                            $place['distance_km'],
                            ENT_QUOTES
                        );

                        $opening_time = htmlspecialchars(
                            $place['opening_time'],
                            ENT_QUOTES
                        );

                        $closing_time = htmlspecialchars(
                            $place['closing_time'],
                            ENT_QUOTES
                        );

                        $description = htmlspecialchars(
                            $place['description'],
                            ENT_QUOTES
                        );

                        $travel_tips = htmlspecialchars(
                            $place['travel_tips'],
                            ENT_QUOTES
                        );

                    ?>


                        <article class="schedule-item">


                            <div class="schedule-header">


                                <div class="schedule-number">

                                    <?php echo $number; ?>

                                </div>


                                <h3>

                                    <?php echo $place_name; ?>

                                </h3>


                            </div>


                            <div class="schedule-time">

                                <?php echo $start_time; ?>

                                -

                                <?php echo $end_time; ?>

                            </div>


                            <p>

                                <strong>
                                    Category:
                                </strong>

                                <?php echo $place_category; ?>

                            </p>


                            <p>

                                <strong>
                                    Distance:
                                </strong>

                                <?php echo $place_distance; ?>

                                km

                            </p>


                            <p>

                                <strong>
                                    Opening Time:
                                </strong>

                                <?php echo $opening_time; ?>

                            </p>


                            <p>

                                <strong>
                                    Closing Time:
                                </strong>

                                <?php echo $closing_time; ?>

                            </p>


                            <p>

                                <strong>
                                    Description:
                                </strong>

                                <?php echo $description; ?>

                            </p>


                            <?php if ($travel_tips !== '') { ?>

                                <p>

                                    <strong>
                                        Travel Tip:
                                    </strong>

                                    <?php echo $travel_tips; ?>

                                </p>

                            <?php } ?>


                        </article>


                    <?php

                        $number++;

                        $start_hours += 2;

                    }

                    ?>

                </div>


            </section>


        <?php } elseif (isset($_GET['places'])) { ?>


            <div class="empty-message">

                Please select at least one place to create
                your day plan.

            </div>


        <?php } ?>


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