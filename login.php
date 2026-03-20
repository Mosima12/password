<?php
include "db.php";
$message = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $row['password'])) {
            $message = "<div class='message success'>Login successful!</div>";
        } else {
            $message = "<div class='message error'>Incorrect password!</div>";
        }

    } else {
        $message = "<div class='message error'>User not found!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter username" required>
        <input type="password" name="password" placeholder="Enter password" required>
        <button name="login">Login</button>
    </form>

    <?php echo $message; ?>

    <br>
    <a href="index.php">⬅ Back</a>
</div>

</body>
</html>