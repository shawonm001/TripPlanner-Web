<?php
require_once "auth.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Trip - TripPlanner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <a href="my_trips.php" class="back">‹ All trips</a>

    <h1>Create a trip</h1>
    <p>A few details to start. Leave the rest open.</p>

    <form action="save_trip.php" method="POST">

        <label>Trip name</label>
        <input type="text" name="trip_name"
               maxlength="100" required>

        <label>Destination</label>
        <input type="text" name="destination"
               maxlength="150" required>

        <div class="dates">
            <div>
                <label>Start date</label>
                <input type="date" name="start_date" required>
            </div>

            <div>
                <label>End date</label>
                <input type="date" name="end_date" required>
            </div>
        </div>

        <button type="submit">Create trip</button>

    </form>

    <p class="note">You can change these details anytime.</p>

</div>

<!-- Client-side form validation -->
<script src="validation.js"></script>

</body>
</html>