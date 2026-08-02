<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "safety_app", 3306);

$user_id = $_POST['user_id'];

$result = $conn->query("SELECT * FROM contacts WHERE user_id='$user_id'");

$data = array();

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
