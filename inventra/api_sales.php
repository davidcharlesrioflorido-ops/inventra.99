<?php
include 'db.php';

$res=$conn->query("SELECT order_date, COUNT(*) c FROM orders GROUP BY order_date");

$l=[];$v=[];

while($r=$res->fetch_assoc()){
$l[]=$r['order_date'];
$v[]=$r['c'];
}

echo json_encode(["labels"=>$l,"values"=>$v]);
?>