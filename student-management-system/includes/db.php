

 <?php

    $host = "localhost";
    $user = "root";
    $password = "newpassword";
    $database = "student_management_system";

    // Create connection
    $conn = new mysqli($host, $user, $password, $database, "3307");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    ?>

