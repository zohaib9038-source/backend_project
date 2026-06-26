<?php
include 'auth_check.php';


header("Content-Type: application/json");

include '../includes/db.php';

//getting data from POST 
$name   = $_POST['name'];
$email  = $_POST['email'];
$course = $_POST['course'];
$phone  = $_POST['phone'];


$query = "INSERT INTO students (name, email, course, phone)
          VALUES ('$name', '$email', '$course', '$phone')";

$result = mysqli_query($conn, $query);

// Success and error 

if ($result) {
    echo json_encode(["status" => "success", "message" => "Student added successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add student"]);
}
