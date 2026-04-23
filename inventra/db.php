<?php
$conn = new mysqli("localhost","root","","inventra");
if($conn->connect_error){
    die("DB Error");
}
?>