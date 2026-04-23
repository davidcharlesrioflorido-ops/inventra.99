<?php
include 'db.php';

$id = intval($_POST['id']);
$type = $_POST['type'];

$q = $conn->query("SELECT quantity FROM products WHERE id=$id");
$data = $q->fetch_assoc();
$current = $data['quantity'];

if($type == "add"){
    $new = $current + 1;
} else {
    $new = max(0, $current - 1);
}

$conn->query("UPDATE products SET quantity=$new WHERE id=$id");

echo $new;