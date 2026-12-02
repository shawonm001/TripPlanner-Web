<?php
require_once "auth.php";
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int) ($_POST["id"] ?? 0);
    $user_id = $_SESSION["user_id"];

    // Verify security token
    if (empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? "")) {
        die("Invalid request.");
    }

    // Delete only trips belonging to the logged-in user
    $stmt = $conn->prepare(
        "DELETE FROM trips WHERE trip_id = ? AND user_id = ?"
    );

    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        header("Location: my_trips.php");
        exit();
    } else {
        echo "Error deleting trip.";
    }
}
?>