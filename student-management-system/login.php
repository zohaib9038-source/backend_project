<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<style>

</style>

<body>
    <div class="container">

        <h2>Admin Login</h2>

        <form id="loginForm" action="process_login.php" method="POST">

            <input type="text" name="username" placeholder="Username">

            <input type="password" name="password" placeholder="Password">

            <button type="submit">Login</button>

        </form>
        <p class='registration'>Don't have an account? <a href="registration.php">Register</a></p>

    </div>
    <script src="./js/script.js"></script>
</body>

</html>