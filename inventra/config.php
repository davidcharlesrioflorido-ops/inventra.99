<?php
$conn = new mysqli("localhost", "root", "", "inventra");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>