<?php
$conn = new mysqli("localhost", "root", "", "safety_app", 3306);

$user_id = $_POST['user_id'];
$name    = $_POST['name'];
$phone   = $_POST['phone'];

if ($conn->query("INSERT INTO contacts(user_id, name, phone) VALUES('$user_id','$name','$phone')")) {
    echo "success";
} else {
    echo "error";
}
?>
