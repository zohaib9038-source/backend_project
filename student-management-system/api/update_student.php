<?php
include 'auth_check.php';

header("Content-Type: application/json");

include '../includes/db.php';

$id     = $_POST['id'];
$name   = $_POST['name'];
$email  = $_POST['email'];
$course = $_POST['course'];
$phone  = $_POST['phone'];


$query = "UPDATE students
          SET name='$name', email='$email', course='$course', phone='$phone'
          WHERE id='$id'";

$result = mysqli_query($conn, $query);


if ($result) {
    echo json_encode(["status" => "success", "message" => "Student updates Successfuy"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to update student"]);
}
