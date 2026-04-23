<?php include 'auth.php'; include 'db.php'; ?>

<?php
// ADD CUSTOMER
if(isset($_POST['add'])){
    $conn->query("INSERT INTO customers(name, contact)
    VALUES('{$_POST['name']}','{$_POST['contact']}')");
}

// UPDATE CUSTOMER
if(isset($_POST['update'])){
    $conn->query("UPDATE customers SET 
    name='{$_POST['name']}',
    contact='{$_POST['contact']}'
    WHERE id='{$_POST['id']}'");
}

// DELETE
if(isset($_GET['delete'])){
    $conn->query("DELETE FROM customers WHERE id='{$_GET['delete']}'");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Customers</title>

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
    padding:20px;
}

/* HEADER */
h1{
    margin-top:0;
}

/* FORM */
form{
    background:#2a1e18;
    padding:15px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.4);
    max-width:400px;
    margin-bottom:20px;
    border:1px solid #3b2a21;
}

input{
    width:100%;
    padding:10px;
    margin:6px 0;
    border:1px solid #4e342e;
    border-radius:8px;
    background:#1f1612;
    color:#f5f0e6;
}

button{
    width:100%;
    padding:10px;
    background:#8d6e63;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
    transition:0.2s;
}

button:hover{
    background:#a1887f;
}

/* CARD */
.card{
    background:#2a1e18;
    padding:15px;
    margin:10px 0;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.4);
    display:flex;
    justify-content:space-between;
    align-items:center;
    border:1px solid #3b2a21;
}

/* BUTTONS */
.btn{
    padding:5px 10px;
    border-radius:6px;
    color:white;
    text-decoration:none;
    font-size:12px;
    margin-left:5px;
}

.delete{background:#b71c1c;}
.delete:hover{background:#d32f2f;}

/* EDIT FORM */
.edit-box{
    display:inline-block;
}

.edit-box input{
    width:120px;
    margin:3px;
}

/* MODE BUTTON */
.mode-btn{
    float:right;
    padding:8px 12px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    background:#8d6e63;
    color:white;
}

.mode-btn:hover{
    background:#a1887f;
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

body.light-mode .sidebar a:hover{
    background:#c9b29c;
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

<button class="mode-btn" onclick="toggleMode()">🌙 Dark Mode</button>

<h1>👥 Customers</h1>

<!-- ADD FORM -->
<form method="POST">
<input name="name" placeholder="Customer Name" required>
<input name="contact" placeholder="Contact">
<button name="add">➕ Add Customer</button>
</form>

<!-- LIST -->
<?php
$res = $conn->query("SELECT * FROM customers");

while($r = $res->fetch_assoc()){
?>

<div class="card">

<div>
    <b><?= $r['name'] ?></b><br>
    <small><?= $r['contact'] ?></small>
</div>

<div>
    <form method="POST" class="edit-box">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <input name="name" value="<?= $r['name'] ?>">
        <input name="contact" value="<?= $r['contact'] ?>">
        <button name="update">Update</button>
    </form>

    <a href="?delete=<?= $r['id'] ?>" class="btn delete"
       onclick="return confirm('Delete this customer?')">
       Delete
    </a>
</div>

</div>

<?php } ?>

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