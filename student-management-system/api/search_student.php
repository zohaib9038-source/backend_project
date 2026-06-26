<?php
include 'auth_check.php';

header("Content-Type: application/json");

include '../includes/db.php';


$search = $_GET['search'];

$query = "SELECT * FROM students WHERE name LIKE '%$search%'";
$result = mysqli_query($conn, $query);


$students = [];

while ($row = mysqli_fetch_assoc($result)) {
    $students[] = $row;
}


echo json_encode($students);

?>
