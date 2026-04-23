<?php 
include 'auth.php'; 
include 'db.php'; 

// ===================== UPDATE ORDER =====================
if(isset($_POST['update'])){
    $id = (int)$_POST['id'];
    $qty = (int)$_POST['quantity'];
    $date = $_POST['date'];

    // get old order
    $old = $conn->query("
        SELECT product_id, quantity 
        FROM orders 
        WHERE id=$id
    ")->fetch_assoc();

    if($old){
        $product_id = (int)$old['product_id'];
        $old_qty = (int)$old['quantity'];

        // update order
        $conn->query("
            UPDATE orders 
            SET quantity = $qty,
                created_at = '$date 00:00:00'
            WHERE id = $id
        ");

        // adjust stock
        $diff = $qty - $old_qty;

        $conn->query("
            UPDATE products 
            SET quantity = quantity - $diff
            WHERE id = $product_id
        ");
    }
}

// ===================== DELETE ORDER =====================
if(isset($_POST['delete'])){
    $id = (int)$_POST['id'];

    $order = $conn->query("
        SELECT product_id, quantity 
        FROM orders 
        WHERE id=$id
    ")->fetch_assoc();

    if($order){
        $product_id = (int)$order['product_id'];
        $qty = (int)$order['quantity'];

        // restore stock
        $conn->query("
            UPDATE products 
            SET quantity = quantity + $qty
            WHERE id = $product_id
        ");

        // delete order
        $conn->query("DELETE FROM orders WHERE id = $id");
    }
}

// ===================== CHART DATA =====================
$labels = [];
$values = [];
$colors = [];

$chart = $conn->query("
SELECT 
    COALESCE(p.name, 'Deleted Product') AS name,
    SUM(o.quantity) AS total_sold
FROM orders o
LEFT JOIN products p ON o.product_id = p.id
GROUP BY o.product_id, p.name
ORDER BY total_sold DESC
");

$colorList = ["#8d6e63","#a1887f","#6d4c41","#bcaaa4","#5d4037","#d7ccc8","#3e2723"];

$i = 0;
while($row = $chart->fetch_assoc()){
    $labels[] = $row['name'];
    $values[] = $row['total_sold'];
    $colors[] = $colorList[$i % count($colorList)];
    $i++;
}

// ===================== ORDERS =====================
$orders = $conn->query("
SELECT 
    o.id,
    o.product_id,
    COALESCE(p.name, 'Deleted Product') AS product,
    o.quantity,
    o.created_at
FROM orders o
LEFT JOIN products p ON o.product_id = p.id
ORDER BY o.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Analytics</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#15110e;
    display:flex;
    color:#f5f0e6;
}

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
}

.main{
    margin-left:220px;
    width:100%;
    padding:20px;
}

.mode-btn{
    float:right;
    padding:8px 12px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    background:#8d6e63;
    color:white;
}

.chart-box{
    background:#2a1e18;
    padding:20px;
    border-radius:12px;
    max-width:900px;
    margin:auto;
}

table{
    width:100%;
    margin-top:25px;
    background:#2a1e18;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
}

th, td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #3b2a21;
}

th{
    background:#3e2723;
}

input{
    padding:6px;
    width:90px;
}

button{
    padding:5px 10px;
    background:#8d6e63;
    border:none;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

.del-btn{
    background:#b71c1c;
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

<div class="chart-box">
    <h2>📊 Best Selling Products</h2>
    <canvas id="salesChart"></canvas>
</div>

<h2 style="margin-top:30px;">📋 Orders</h2>

<table>
<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Qty</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php while($r = $orders->fetch_assoc()){ ?>

<tr>
<form method="POST">

    <td><?= $r['id'] ?></td>
    <td><?= $r['product'] ?></td>

    <td>
        <input type="number" name="quantity" value="<?= $r['quantity'] ?>">
    </td>

    <td>
        <input type="date" name="date"
        value="<?= date('Y-m-d', strtotime($r['created_at'])) ?>">
    </td>

    <td>
        <input type="hidden" name="id" value="<?= $r['id'] ?>">

        <button type="submit" name="update">Update</button>

        <button type="submit" name="delete" class="del-btn"
            onclick="return confirm('Delete this order?')">
            Delete
        </button>
    </td>

</form>
</tr>

<?php } ?>

</table>

</div>

<script>
function toggleMode(){
    document.body.classList.toggle("light-mode");
}

new Chart(document.getElementById("salesChart"), {
    type: "bar",
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: "Total Sold",
            data: <?= json_encode($values) ?>,
            backgroundColor: <?= json_encode($colors) ?>
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>