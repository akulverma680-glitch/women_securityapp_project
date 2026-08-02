<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "safety_app", 3306);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed"]);
    exit;
}

$email    = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "User not found"]);
    exit;
}

$stmt->bind_result($id, $hashed);
$stmt->fetch();

if (password_verify($password, $hashed)) {
    echo json_encode(["status" => "success", "user_id" => $id]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid password"]);
}
?>
