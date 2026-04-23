<?php
include 'db.php';

$res = $conn->query("SELECT * FROM products");

while($row=$res->fetch_assoc()){
    echo "<div class='card'>
        <img src='uploads/{$row['image']}' width='60'><br>
        {$row['name']} - {$row['price']}
    </div>";
}
?>