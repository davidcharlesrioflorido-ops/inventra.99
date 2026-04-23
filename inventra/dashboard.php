<?php include 'db.php'; ?>

<?php
$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM products WHERE name LIKE '%$search%'";
} else {
    $query = "SELECT * FROM products";
}

$result = $conn->query($query);
$total = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc();
$stock = $conn->query("SELECT SUM(quantity) as total_stock FROM products")->fetch_assoc();
$low = $conn->query("SELECT COUNT(*) as low FROM products WHERE quantity <= 5")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Inventra Dashboard</title>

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
    box-shadow:2px 0 20px rgba(0,0,0,0.5);
}

.sidebar a{
    display:block;
    color:#f5f0e6;
    padding:12px 20px;
    text-decoration:none;
    transition:0.2s;
}

.sidebar a:hover{
    background:#3b2a21;
    padding-left:25px;
}

/* MAIN */
.main{
    margin-left:220px;
    width:100%;
}

/* HEADER */
.header{
    background:linear-gradient(135deg,#5c4033,#3e2723);
    color:#f5f0e6;
    padding:20px;
    font-size:22px;
    font-weight:bold;
    letter-spacing:1px;
}

/* DARK MODE BUTTON */
.mode-btn{
    float:right;
    padding:8px 12px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    background:#8d6e63;
    color:white;
    transition:0.3s;
}

.mode-btn:hover{
    background:#a1887f;
}

/* CONTAINER */
.container{
    padding:20px;
}

/* CARDS */
.card{
    background:#2a1e18;
    padding:20px;
    border-radius:14px;
    width:200px;
    display:inline-block;
    margin:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.4);
    text-align:center;
    border:1px solid #3b2a21;
}

/* ALERT */
.alert{
    background:#6d4c41;
    color:#fff;
    padding:10px;
    border-radius:8px;
    margin-top:10px;
}

/* SEARCH */
.search-box{
    display:flex;
    gap:10px;
    margin-top:20px;
}

.search-box input{
    flex:1;
    padding:12px;
    border:1px solid #4e342e;
    border-radius:8px;
    background:#1f1612;
    color:#f5f0e6;
}

.search-box button{
    padding:12px;
    background:#8d6e63;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

.add-btn{
    padding:12px;
    background:#6d4c41;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

/* TABLE */
table{
    width:100%;
    background:#2a1e18;
    margin-top:20px;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.4);
}

th{
    background:#3e2723;
    color:#f5f0e6;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #3b2a21;
}

/* BUTTONS */
.btn{
    padding:6px 10px;
    border-radius:6px;
    color:white;
    text-decoration:none;
    font-size:13px;
    margin:2px;
    display:inline-block;
}

.edit{background:#8d6e63;}
.delete{background:#b71c1c;}

.edit:hover{background:#a1887f;}
.delete:hover{background:#d32f2f;}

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

body.light-mode .sidebar a:hover{
    background:#c9b29c;
}

body.light-mode .header{
    background:linear-gradient(135deg,#e0c3a0,#c49a6c);
    color:#2b1d16;
}

body.light-mode .card{
    background:#fff;
    color:#2b1d16;
    border:1px solid #d1bfa7;
}

body.light-mode table{
    background:#fff;
    color:#2b1d16;
}

body.light-mode th{
    background:#c49a6c;
}

body.light-mode td{
    color:#2b1d16;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="analytics.php">📊 Analytics</a>
    <a href="customers.php">👥 Customers</a>
    <a href="products.php">📦 Products</a>
    <a href="orders.php">🧾 Orders</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<div class="header">
📦 INVENTRA DASHBOARD

<button class="mode-btn" onclick="toggleMode()">🌙 Dark Mode</button>

</div>

<div class="container">

<!-- CARDS -->
<div class="card">
    <h3>Total Products</h3>
    <h2><?= $total['count'] ?></h2>
</div>

<div class="card">
    <h3>Total Stock</h3>
    <h2><?= $stock['total_stock'] ?></h2>
</div>

<div class="card">
    <h3>Low Stock</h3>
    <h2><?= $low['low'] ?></h2>
</div>

<?php if($low['low'] > 0){ ?>
<div class="alert">
⚠ Warning: <?= $low['low'] ?> product(s) are low on stock!
</div>
<?php } ?>

<!-- SEARCH -->
<form method="GET" class="search-box">
    <input type="text" name="search" value="<?= $search ?>" placeholder="Search product...">
    <button type="submit">Search</button>
    <a href="add_products.php" class="add-btn">+ Add Product</a>
</form>

<!-- TABLE -->
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Category</th>
    <th>Description</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['category'] ?></td>
    <td><?= $row['description'] ?></td>
    <td><?= $row['quantity'] ?></td>
    <td><?= $row['price'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
        <a href="delete.php?id=<?= $row['id'] ?>" class="btn delete"
           onclick="return confirm('Delete this product?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</div>

<script>
function toggleMode(){
    document.body.classList.toggle("light-mode");

    let btn = document.querySelector(".mode-btn");

    if(document.body.classList.contains("light-mode")){
        btn.innerHTML = "☀ Light Mode";
    } else {
        btn.innerHTML = "🌙 Dark Mode";
    }
}
</script>

</body>
</html>