<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO admin(username, email, password)
              VALUES('$username', '$email', '$password')";

    if (mysqli_query($conn, $query)) {
        header("Location: login.php");
        exit();
    } else {
        echo "Registration Failed";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Registration</title>
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="container">
        <h2>Registration</h2>

        <form id="registerForm" action="registration.php" method="POST">

            <input type="text" id="username"
                name="username" placeholder="Username" required>

            <input type="email" id="email"
                name="email" placeholder="Email" required>

            <input type="password" id="password"
                name="password" placeholder="Password" required>

            <button type="submit">Register</button>

        </form>

        <p class='registration'>
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

    <script src="./js/script.js"></script>
</body>

</html>