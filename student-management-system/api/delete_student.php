<?php
include 'auth_check.php';

header("Content-Type: application/json");

include '../includes/db.php';


$id = intval($_GET['id']);


$query = "DELETE FROM students WHERE id = '$id'";
$result = mysqli_query($conn, $query);

// Success or error 
if ($result) {
    echo json_encode(["status" => "success", "message" => "Student deleted sucessfuly"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to delete student."]);
}
