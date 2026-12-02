<?php
require_once "auth.php";
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION["user_id"];
    $name = trim($_POST["trip_name"] ?? "");
    $destination = trim($_POST["destination"] ?? "");
    $start = $_POST["start_date"] ?? "";
    $end = $_POST["end_date"] ?? "";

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


    $stmt = $conn->prepare(
        "INSERT INTO trips
        (trip_name, destination, start_date, end_date, user_id)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssi", $name, $destination, $start, $end, $user_id
    );

    if ($stmt->execute()) {
        header("Location: my_trips.php");
        exit;
    } else {
        echo "Error saving trip.";
    }
}
?>