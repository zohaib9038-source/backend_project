
<?php
session_start();
header("Content-Type: application/json");
if (!isset($_SESSION['admin'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Unauthorized access. Please login first."]);
    exit();
}
?>
