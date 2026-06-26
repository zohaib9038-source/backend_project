<?php
include 'auth_check.php';


header("Content-Type: application/json");

include '../includes/db.php';


$id = intval($_GET['id']);


$query = "SELECT * FROM students WHERE id = '$id'";
$result = mysqli_query($conn, $query);

$student = mysqli_fetch_assoc($result);

// convert Student  data into JSON
echo json_encode($student);
