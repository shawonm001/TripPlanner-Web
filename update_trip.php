<?php
require_once "auth.php";
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int) ($_POST["id"] ?? 0);
    $user_id = $_SESSION["user_id"];

    $name = trim($_POST["trip_name"] ?? "");
    $destination = trim($_POST["destination"] ?? "");
    $start = $_POST["start_date"] ?? "";
    $end = $_POST["end_date"] ?? "";

    // Verify security token
    if (empty($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? "")) {
        die("Invalid request.");
    }

    // Server-side validation
    if ($name === "" || $destination === "" ||
        $start === "" || $end === "") {
        die("Please fill in all fields.");
    }

    if (strlen($name) > 100 || strlen($destination) > 150) {
        die("Trip name or destination is too long.");
    }

    $startDate = DateTime::createFromFormat("!Y-m-d", $start);
    $endDate = DateTime::createFromFormat("!Y-m-d", $end);

    if (!$startDate || !$endDate ||
        $startDate->format("Y-m-d") !== $start ||
        $endDate->format("Y-m-d") !== $end) {
        die("Please enter valid dates.");
    }

    if ($end < $start) {
        die("End date cannot be before start date.");
    }

    // Update only trips belonging to the logged-in user
    $stmt = $conn->prepare(
        "UPDATE trips
         SET trip_name = ?, destination = ?,
         start_date = ?, end_date = ?
         WHERE trip_id = ? AND user_id = ?"
    );

    $stmt->bind_param(
        "ssssii", $name, $destination,
        $start, $end, $id, $user_id
    );

    if ($stmt->execute()) {
        header("Location: my_trips.php");
        exit();
    } else {
        echo "Error updating trip.";
    }
}
?>