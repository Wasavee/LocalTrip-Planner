<?php
session_start();

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username === "admin" && $password === "admin123") {

        $_SESSION['admin_logged_in'] = true;

        header("Location: admin.php");
        exit;

    } else {

        $error = "Invalid username or password.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login - LocalTrip Planner</title>

<link rel="stylesheet" href="css/style.css">

<style>

.login-container {
    max-width: 450px;
    margin: 60px auto;
    background-color: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.1);
}

.login-container h2 {
    text-align: center;
    color: #1b5e20;
    margin-bottom: 25px;
}

.login-container label {
    display: block;
    font-weight: bold;
    margin-bottom: 6px;
}

.login-container input {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

.login-container button {
    width: 100%;
}

.error-message {
    background-color: #ffebee;
    color: #c62828;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    text-align: center;
}

</style>

</head>

<body>

<header>

<h2>LocalTrip Planner</h2>

<nav>

<a href="index.php">Home</a>

<a href="places.php">Places</a>

<a href="planner.php">Plan My Day</a>

<a href="map.php">Map</a>

</nav>

</header>


<main>

<div class="login-container">

<h2>Admin Login</h2>


<?php if ($error != "") { ?>

<div class="error-message">

<?php echo htmlspecialchars($error); ?>

</div>

<?php } ?>


<form method="POST" action="admin_login.php">


<label>Username</label>

<input
    type="text"
    name="username"
    placeholder="Enter username"
    required
>


<label>Password</label>

<input
    type="password"
    name="password"
    placeholder="Enter password"
    required
>


<button type="submit" name="login">
Login
</button>


</form>

</div>

</main>


<footer>

<p>© 2026 LocalTrip Planner</p>

</footer>

</body>

</html>