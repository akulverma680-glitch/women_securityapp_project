<?php
$conn = new mysqli("localhost", "root", "", "safety_app", 3306);

$phone = $_POST['phone'];

if ($conn->query("DELETE FROM contacts WHERE phone='$phone'")) {
    echo "deleted";
} else {
    echo "error";
}
?>