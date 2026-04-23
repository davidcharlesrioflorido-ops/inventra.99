<?php
include 'config.php';

$res = $conn->query("SELECT id, quantity FROM products");

$data = [];

while($row = $res->fetch_assoc()){
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);