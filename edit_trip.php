<?php
require_once "auth.php";
require_once "db.php";

$id = (int) ($_GET["id"] ?? 0);
$user_id = $_SESSION["user_id"];

// Retrieve the selected trip belonging to the user
$stmt = $conn->prepare(
    "SELECT * FROM trips WHERE trip_id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$trip = $result->fetch_assoc();

if (!$trip) {
    die("Trip not found or access denied.");
}

// Create a security token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Edit Trip - TripPlanner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Edit Trip</h1>

    <form action="update_trip.php" method="POST">

        <input type="hidden" name="id"
               value="<?= $trip["trip_id"] ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label>Trip Name</label>
        <input type="text" name="trip_name"
               value="<?= htmlspecialchars($trip["trip_name"]) ?>"
               required>

        <label>Destination</label>
        <input type="text" name="destination"
               value="<?= htmlspecialchars($trip["destination"]) ?>"
               required>

        <label>Start Date</label>
        <input type="date" name="start_date"
               value="<?= htmlspecialchars($trip["start_date"]) ?>"
               required>

        <label>End Date</label>
        <input type="date" name="end_date"
               value="<?= htmlspecialchars($trip["end_date"]) ?>"
               required>

        <button type="submit">Update Trip</button>

    </form>

    <br>

    <a href="my_trips.php">Back to My Trips</a>

</div>

</body>
</html>