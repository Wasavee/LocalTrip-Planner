<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

include 'db.php';

$message = "";
$edit_place = null;


/* =========================
   DELETE PLACE
   ========================= */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    if ($id > 0) {

        $sql = "DELETE FROM places WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $message = "Place deleted successfully!";
        } else {
            $message = "Error deleting place.";
        }
    }
}


/* =========================
   ADD PLACE
   ========================= */

if (isset($_POST['add_place'])) {

    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $opening_time = $_POST['opening_time'];
    $closing_time = $_POST['closing_time'];
    $distance_km = $_POST['distance_km'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $travel_tips = trim($_POST['travel_tips']);

    $sql = "INSERT INTO places
            (name, category, description, opening_time, closing_time,
             distance_km, latitude, longitude, travel_tips)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssdddds",
        $name,
        $category,
        $description,
        $opening_time,
        $closing_time,
        $distance_km,
        $latitude,
        $longitude,
        $travel_tips
    );

    if ($stmt->execute()) {
        $message = "Place added successfully!";
    } else {
        $message = "Error adding place.";
    }
}


/* =========================
   UPDATE PLACE
   ========================= */

if (isset($_POST['update_place'])) {

    $id = intval($_POST['id']);

    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $opening_time = $_POST['opening_time'];
    $closing_time = $_POST['closing_time'];
    $distance_km = $_POST['distance_km'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $travel_tips = trim($_POST['travel_tips']);

    $sql = "UPDATE places SET
            name = ?,
            category = ?,
            description = ?,
            opening_time = ?,
            closing_time = ?,
            distance_km = ?,
            latitude = ?,
            longitude = ?,
            travel_tips = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssddddsi",
        $name,
        $category,
        $description,
        $opening_time,
        $closing_time,
        $distance_km,
        $latitude,
        $longitude,
        $travel_tips,
        $id
    );

    if ($stmt->execute()) {
        $message = "Place updated successfully!";
    } else {
        $message = "Error updating place.";
    }
}


/* =========================
   GET PLACE FOR EDIT
   ========================= */

if (isset($_GET['edit'])) {

    $id = intval($_GET['edit']);

    if ($id > 0) {

        $sql = "SELECT * FROM places WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $edit_result = $stmt->get_result();

        if ($edit_result->num_rows > 0) {
            $edit_place = $edit_result->fetch_assoc();
        }
    }
}


/* =========================
   GET ALL PLACES
   ========================= */

$sql = "SELECT * FROM places ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin - LocalTrip Planner</title>

<link rel="stylesheet" href="css/style.css">

<style>

/* =========================
   ADMIN STYLES
   ========================= */

.admin-container {
    max-width: 900px;
    margin: 0 auto;
}

.admin-form {
    background-color: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 40px;
}

.admin-form label {
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    font-weight: bold;
}

.admin-form input,
.admin-form textarea,
.admin-form select {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

.admin-form textarea {
    min-height: 100px;
    resize: vertical;
}

.admin-form button {
    margin-top: 20px;
}


/* MESSAGE */

.message {
    background-color: #e8f5e9;
    color: #1b5e20;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: bold;
}


/* EXISTING PLACES */

.admin-place {
    background-color: #ffffff;
    padding: 20px;
    margin: 15px 0;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.admin-place h3 {
    color: #1b5e20;
    margin-bottom: 10px;
}


/* BUTTONS */

.admin-actions {
    margin-top: 15px;
}

.edit-button,
.delete-button,
.cancel-button {
    display: inline-block;
    padding: 9px 15px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    font-weight: bold;
    margin-right: 8px;
}

.edit-button {
    background-color: #1976d2;
}

.edit-button:hover {
    background-color: #0d47a1;
}

.delete-button {
    background-color: #c62828;
}

.delete-button:hover {
    background-color: #8e0000;
}

.cancel-button {
    background-color: #777;
}

.cancel-button:hover {
    background-color: #555;
}


/* =========================
   LOGOUT BUTTON
   ========================= */

.logout-button {
    display: inline-block;
    padding: 10px 18px;
    background-color: #c62828;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    margin-bottom: 25px;
}

.logout-button:hover {
    background-color: #8e0000;
}

</style>

</head>


<body>


<!-- =========================
     HEADER
     ========================= -->

<header>

<h2>LocalTrip Planner</h2>

<nav>

<a href="index.php">Home</a>

<a href="places.php">Places</a>

<a href="planner.php">Plan My Day</a>

<a href="map.php">Map</a>

<a href="admin.php">Admin</a>

</nav>

</header>


<!-- =========================
     MAIN
     ========================= -->

<main>

<h1>Admin Dashboard</h1>

<a href="admin_logout.php" class="logout-button">Logout</a>

<p>
Manage tourist places in the LocalTrip Planner system.
</p>


<div class="admin-container">


<?php if ($message != "") { ?>

<div class="message">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>


<!-- =========================
     EDIT PLACE
     ========================= -->

<?php if ($edit_place != null) { ?>

<div class="admin-form">

<h2>Edit Place</h2>

<form method="POST" action="admin.php">

<input
    type="hidden"
    name="id"
    value="<?php echo $edit_place['id']; ?>"
>


<label>Place Name</label>

<input
    type="text"
    name="name"
    value="<?php echo htmlspecialchars($edit_place['name']); ?>"
    required
>


<label>Category</label>

<select name="category" required>

<option value="">Select Category</option>

<option value="Nature"
<?php if ($edit_place['category'] == "Nature") echo "selected"; ?>>
Nature
</option>

<option value="Religious"
<?php if ($edit_place['category'] == "Religious") echo "selected"; ?>>
Religious
</option>

<option value="Historical"
<?php if ($edit_place['category'] == "Historical") echo "selected"; ?>>
Historical
</option>

<option value="Adventure"
<?php if ($edit_place['category'] == "Adventure") echo "selected"; ?>>
Adventure
</option>

<option value="Other"
<?php if ($edit_place['category'] == "Other") echo "selected"; ?>>
Other
</option>

</select>


<label>Description</label>

<textarea
    name="description"
    required
><?php echo htmlspecialchars($edit_place['description']); ?></textarea>


<label>Opening Time</label>

<input
    type="time"
    name="opening_time"
    value="<?php echo htmlspecialchars($edit_place['opening_time']); ?>"
    required
>


<label>Closing Time</label>

<input
    type="time"
    name="closing_time"
    value="<?php echo htmlspecialchars($edit_place['closing_time']); ?>"
    required
>


<label>Distance (km)</label>

<input
    type="number"
    name="distance_km"
    step="0.01"
    value="<?php echo htmlspecialchars($edit_place['distance_km']); ?>"
    required
>


<label>Latitude</label>

<input
    type="number"
    name="latitude"
    step="0.0000001"
    value="<?php echo htmlspecialchars($edit_place['latitude']); ?>"
    required
>


<label>Longitude</label>

<input
    type="number"
    name="longitude"
    step="0.0000001"
    value="<?php echo htmlspecialchars($edit_place['longitude']); ?>"
    required
>


<label>Travel Tips</label>

<textarea
    name="travel_tips"
    required
><?php echo htmlspecialchars($edit_place['travel_tips']); ?></textarea>


<button type="submit" name="update_place">
Update Place
</button>


<a href="admin.php" class="cancel-button">
Cancel
</a>


</form>

</div>


<?php } else { ?>


<!-- =========================
     ADD PLACE
     ========================= -->

<div class="admin-form">

<h2>Add New Place</h2>

<form method="POST" action="admin.php">


<label>Place Name</label>

<input
    type="text"
    name="name"
    placeholder="Enter place name"
    required
>


<label>Category</label>

<select name="category" required>

<option value="">Select Category</option>

<option value="Nature">Nature</option>

<option value="Religious">Religious</option>

<option value="Historical">Historical</option>

<option value="Adventure">Adventure</option>

<option value="Other">Other</option>

</select>


<label>Description</label>

<textarea
    name="description"
    placeholder="Enter place description"
    required
></textarea>


<label>Opening Time</label>

<input
    type="time"
    name="opening_time"
    required
>


<label>Closing Time</label>

<input
    type="time"
    name="closing_time"
    required
>


<label>Distance (km)</label>

<input
    type="number"
    name="distance_km"
    step="0.01"
    min="0"
    placeholder="Example: 5.80"
    required
>


<label>Latitude</label>

<input
    type="number"
    name="latitude"
    step="0.0000001"
    placeholder="Example: 7.9148200"
    required
>


<label>Longitude</label>

<input
    type="number"
    name="longitude"
    step="0.0000001"
    placeholder="Example: 80.5787500"
    required
>


<label>Travel Tips</label>

<textarea
    name="travel_tips"
    placeholder="Enter travel tips"
    required
></textarea>


<button type="submit" name="add_place">
Add Place
</button>


</form>

</div>


<?php } ?>


<!-- =========================
     EXISTING PLACES
     ========================= -->

<h2>Existing Places</h2>


<?php

if ($result && $result->num_rows > 0) {

    while ($place = $result->fetch_assoc()) {

?>


<div class="admin-place">


<h3>
<?php echo htmlspecialchars($place['name']); ?>
</h3>


<p>
<strong>Category:</strong>
<?php echo htmlspecialchars($place['category']); ?>
</p>


<p>
<strong>Distance:</strong>
<?php echo htmlspecialchars($place['distance_km']); ?> km
</p>


<p>
<strong>Opening:</strong>
<?php echo htmlspecialchars($place['opening_time']); ?>
</p>


<p>
<strong>Closing:</strong>
<?php echo htmlspecialchars($place['closing_time']); ?>
</p>


<p>
<strong>Latitude:</strong>
<?php echo htmlspecialchars($place['latitude']); ?>
</p>


<p>
<strong>Longitude:</strong>
<?php echo htmlspecialchars($place['longitude']); ?>
</p>


<div class="admin-actions">


<a
    href="admin.php?edit=<?php echo $place['id']; ?>"
    class="edit-button"
>
Edit
</a>


<a
    href="admin.php?delete=<?php echo $place['id']; ?>"
    class="delete-button"
    onclick="return confirm('Are you sure you want to delete this place?');"
>
Delete
</a>


</div>


</div>


<?php

    }

} else {

?>


<p>No places available.</p>


<?php } ?>


</div>

</main>


<!-- =========================
     FOOTER
     ========================= -->

<footer>

<p>© 2026 LocalTrip Planner</p>

</footer>


</body>

</html>