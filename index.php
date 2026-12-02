<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TripPlanner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Welcome to TripPlanner</h1>

    <p>Plan your trips and organize your travel activities.</p>

    <?php if (isset($_SESSION["user_id"])): ?>

        <h2>Hello, <?= htmlspecialchars($_SESSION["name"]) ?>!</h2>

        <p>Where are you traveling next?</p>

        <a href="create_trip.php">Create a Trip</a>

        <br><br>

        <a href="my_trips.php">My Trips</a>

        <br><br>

        <a href="logout.php">Logout</a>

    <?php else: ?>

        <p>Create an account to start planning your next adventure.</p>

        <a href="register.php">Create an Account</a>

        <br><br>

        <a href="login.php">Login</a>

    <?php endif; ?>

</div>

</body>
</html>