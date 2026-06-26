<?php
include 'auth_check.php';


header("Content-Type: application/json");

include '../includes/db.php';

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);

// insert Students data into arra
$students = [];

while ($row = mysqli_fetch_assoc($result)) {
    $students[] = $row;
}

// Array ko JSON mein convert karna
echo json_encode($students);

?>
