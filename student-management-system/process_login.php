<?php

session_set_cookie_params(0);
session_start();
include 'includes/db.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$query = "SELECT * FROM admin
WHERE username='$username'
AND password='$password'";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {

    $_SESSION['admin'] = $username;
    $_SESSION['last_activity'] = time();

    header("Location: admin/dashboard.php");
    exit();
} else {

    echo "Login Failed";
}
