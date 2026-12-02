<?php
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Server-side validation
    if (empty($name) || strlen($name) > 100 ||
        strlen($email) > 150 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8) {

        $error = "Please enter valid information.";

    } else {
        // Check if email already exists
        $stmt = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Hash password before saving
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param("sss", $name, $email, $hash);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Register - TripPlanner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Create Account</h1>
    <p>Start planning your next trip.</p>

    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>

    <form method="POST" id="registerForm">

        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password"
               minlength="8" required>

        <button type="submit">Register</button>

    </form>

    <p>Already have an account?
        <a href="login.php">Login</a>
    </p>

    <a href="index.php">Back to Home</a>
</div>

</body>
</html>