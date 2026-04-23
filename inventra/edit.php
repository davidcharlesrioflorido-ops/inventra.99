<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $conn->query("UPDATE products SET 
        name='$name',
        category='$category',
        description='$description',
        quantity='$quantity',
        price='$price'
        WHERE id=$id
    ");

    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#15110e;
    color:#f5f0e6;
}

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    width:420px;
    background:#2a1e18;
    padding:30px;
    border-radius:15px;
    border:1px solid #3b2a21;
}

input,textarea{
    width:100%;
    padding:12px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #4e342e;
    background:#1f1612;
    color:#f5f0e6;
}

textarea{
    height:80px;
    resize:none;
}

button{
    width:100%;
    padding:12px;
    background:#8d6e63;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

.back{
    display:block;
    text-align:center;
    margin-top:10px;
    color:#b0a59a;
    text-decoration:none;
}

/* LIGHT MODE */
body.light-mode{
    background:#f5efe6;
    color:#2b1d16;
}

body.light-mode .card{
    background:#fff;
    color:#2b1d16;
    border:1px solid #d1bfa7;
}

body.light-mode input,
body.light-mode textarea{
    background:#fff;
    color:#2b1d16;
    border:1px solid #d1bfa7;
}
</style>
</head>

<body>

<div class="container">

<div class="card">

<h2>✏️ Edit Product</h2>

<form method="POST">

<input name="name" value="<?= htmlspecialchars($data['name']) ?>" required>

<input name="category" value="<?= htmlspecialchars($data['category']) ?>">

<textarea name="description"><?= htmlspecialchars($data['description']) ?></textarea>

<input name="quantity" value="<?= $data['quantity'] ?>">

<input name="price" value="<?= $data['price'] ?>">

<button name="update">Update</button>

</form>

<a class="back" href="products.php">← Back</a>

</div>

</div>

</body>
</html>