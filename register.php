<?php
include "db.php";
$message = "";

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hash')";

    if ($conn->query($sql)) {
        $message = "<div class='message success'>Registered successfully!</div>";
    } else {
        $message = "<div class='message error'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter username" required>
        <input type="password" name="password" placeholder="Enter password" required>
        <button name="register">Register</button>
    </form>

    <?php echo $message; ?>

    <br>
    <a href="index.php">⬅ Back</a>
</div>

</body>
</html>