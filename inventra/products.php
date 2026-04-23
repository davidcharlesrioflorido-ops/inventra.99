<?php include 'auth.php'; include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#15110e;
    display:flex;
    color:#f5f0e6;
}

/* SIDEBAR */
.sidebar{
    width:220px;
    height:100vh;
    background:#2b1d16;
    position:fixed;
    padding-top:20px;
}

.sidebar a{
    display:block;
    color:#f5f0e6;
    padding:12px 20px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#3b2a21;
    padding-left:25px;
}

/* MAIN */
.main{
    margin-left:220px;
    width:100%;
    padding:20px;
}

/* FORM */
form{
    background:#2a1e18;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
    border:1px solid #3b2a21;
}

form input{
    width:100%;
    padding:10px;
    margin:6px 0;
    border-radius:8px;
    border:1px solid #4e342e;
    background:#1f1612;
    color:#f5f0e6;
}

form button{
    width:100%;
    padding:12px;
    background:#8d6e63;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

.grid{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
}

.card{
    background:#2a1e18;
    width:200px;
    padding:15px;
    border-radius:12px;
    border:1px solid #3b2a21;
    text-align:center;
}

.card img{
    width:100%;
    height:120px;
    object-fit:cover;
    border-radius:10px;
    margin-bottom:8px;
}

.card a{
    display:inline-block;
    margin-top:8px;
    padding:6px 10px;
    background:#b71c1c;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.controls button{
    padding:5px 8px;
    margin:3px;
    border:none;
    border-radius:6px;
    background:#8d6e63;
    color:white;
    cursor:pointer;
}

.mode-btn{
    float:right;
    padding:8px 12px;
    border:none;
    border-radius:8px;
    background:#8d6e63;
    color:white;
    cursor:pointer;
}

/* LIGHT MODE */
body.light-mode{
    background:#f5efe6;
    color:#2b1d16;
}

body.light-mode .sidebar{
    background:#d7c4b0;
}

body.light-mode .sidebar a{
    color:#2b1d16;
}

body.light-mode form,
body.light-mode .card{
    background:#fff;
    color:#2b1d16;
    border:1px solid #d1bfa7;
}

body.light-mode input{
    background:#fff;
    color:#2b1d16;
    border:1px solid #d1bfa7;
}
</style>
</head>

<body>

<div class="sidebar">
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="analytics.php">📊 Analytics</a>
    <a href="customers.php">👥 Customers</a>
    <a href="products.php">📦 Products</a>
    <a href="orders.php">🧾 Orders</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

<button class="mode-btn" onclick="toggleMode()">🌙 Dark Mode</button>

<h1>📦 Products</h1>

<!-- 🔥 UPDATED FORM -->
<form method="POST" action="save_product.php" enctype="multipart/form-data">
<input name="name" placeholder="Product Name" required>
<input name="category" placeholder="Category">
<input name="description" placeholder="Description">
<input name="quantity" type="number" placeholder="Quantity">
<input name="price" type="number" placeholder="Price">

<input type="file" name="image" accept="image/*" required>

<button type="submit">➕ Add Product</button>
</form>

<div class="grid">

<?php
$r = $conn->query("SELECT * FROM products");
while($p = $r->fetch_assoc()){
?>

<div class="card">

    <!-- 🔥 SHOW IMAGE -->
    <img src="<?= $p['image'] ? $p['image'] : 'https://via.placeholder.com/150' ?>">

    <b><?= htmlspecialchars($p['name']) ?></b><br>
    <small><?= htmlspecialchars($p['category']) ?></small><br><br>

    💰 ₱<?= $p['price'] ?><br>

    📝 <?= htmlspecialchars($p['description']) ?><br><br>

    📦 <span id="qty<?= $p['id'] ?>"><?= $p['quantity'] ?></span><br>

    
    <a href="edit.php?id=<?= $p['id'] ?>">Edit</a><br>

    <a href="delete_product.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete?')">
        Delete
    </a>
</div>

<?php } ?>

</div>
</div>

<script>
function updateStock(id,type){
    fetch("update_stock.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"id="+id+"&type="+type
    })
    .then(()=>{
        let el=document.getElementById("qty"+id);
        let val=parseInt(el.innerText);

        if(type=="add") el.innerText=val+1;
        if(type=="minus" && val>0) el.innerText=val-1;
    });
}

function toggleMode(){
    document.body.classList.toggle("light-mode");

    let btn=document.querySelector(".mode-btn");

    btn.innerHTML = document.body.classList.contains("light-mode")
        ? "☀ Light Mode"
        : "🌙 Dark Mode";
}
</script>

</body>
</html>