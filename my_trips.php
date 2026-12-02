<?php
require_once "auth.php";
require_once "db.php";

$user_id = $_SESSION["user_id"];

// Retrieve trips belonging to the logged-in user
$stmt = $conn->prepare(
    "SELECT * FROM trips WHERE user_id = ?
     ORDER BY trip_id DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Create a security token for delete requests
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
    <title>My Trips - TripPlanner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>My Trips</h1>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</p>

    <a href="index.php">Home</a> |
    <a href="logout.php">Logout</a>

    <br><br>

    <a href="create_trip.php">+ Create New Trip</a>

    <br><br>

    <?php if ($result->num_rows == 0) { ?>
        <p>No trips yet. Create your first trip!</p>
    <?php } ?>

    <?php while ($trip = $result->fetch_assoc()) { ?>

        <div class="trip">

            <h3>
                <?php echo htmlspecialchars($trip["trip_name"]); ?>
            </h3>

            <p>
                <?php echo htmlspecialchars($trip["destination"]); ?>
            </p>

            <p>
                <?php echo htmlspecialchars($trip["start_date"]); ?>
                to
                <?php echo htmlspecialchars($trip["end_date"]); ?>
            </p>

            <a href="edit_trip.php?id=<?php echo $trip['trip_id']; ?>">
                Edit
            </a>

            <form action="delete_trip.php" method="POST"
                  style="display:inline;"
                  onsubmit="return confirm('Delete this trip?');">

                <input type="hidden" name="id"
                       value="<?php echo $trip['trip_id']; ?>">

                <input type="hidden" name="csrf_token"
                       value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                <button type="submit" class="delete-btn">
                    Delete
                </button>

            </form>

        </div>

    <?php } ?>

</div>

</body>
</html>