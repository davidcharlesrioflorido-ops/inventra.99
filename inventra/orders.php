<?php include 'auth.php'; include 'db.php'; ?>

<?php
// ADD ORDER + STOCK DECREASE
if(isset($_POST['add_order'])){

    $product_id = (int)$_POST['product_id'];
    $customer_id = (int)$_POST['customer_id'];
    $quantity = (int)$_POST['quantity'];

    $check = $conn->query("SELECT quantity FROM products WHERE id=$product_id");
    $product = $check->fetch_assoc();

    if($product && $product['quantity'] >= $quantity){

        $conn->query("
            INSERT INTO orders(product_id, customer_id, quantity)
            VALUES($product_id, $customer_id, $quantity)
        ");

        $conn->query("
            UPDATE products 
            SET quantity = quantity - $quantity 
            WHERE id=$product_id
        ");

        echo "<script>alert('Order placed successfully!');</script>";

    } else {
        echo "<script>alert('Not enough stock!');</script>";
    }
}

// UPDATE ORDER
if(isset($_POST['update'])){

    $id = (int)$_POST['id'];
    $quantity = (int)$_POST['quantity'];
    $date = $_POST['date'];

    $conn->query("
        UPDATE orders SET 
        quantity=$quantity,
        created_at='$date 00:00:00'
        WHERE id=$id
    ");
}

// DELETE ORDER + RESTORE STOCK
if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    $get = $conn->query("SELECT * FROM orders WHERE id=$id");
    $order = $get->fetch_assoc();

    if($order){

        $conn->query("
            UPDATE products 
            SET quantity = quantity + {$order['quantity']} 
            WHERE id={$order['product_id']}
        ");

        $conn->query("DELETE FROM orders WHERE id=$id");

        echo "<script>alert('Order deleted + stock restored!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>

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
    padding-left:25px;
}

.main{
    margin-left:220px;
    width:100%;
    padding:20px;
}

.card{
    background:#2a1e18;
    padding:20px;
    border-radius:12px;
    max-width:500px;
}

select, input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    background:#1f1612;
    color:#f5f0e6;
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

table{
    width:100%;
    margin-top:20px;
    background:#2a1e18;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#3e2723;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #3b2a21;
}

.edit{
    width:80px;
    padding:5px;
    background:#1f1612;
    color:#f5f0e6;
}

.delete-btn{
    background:#b71c1c;
    color:white;
    padding:6px 10px;
    border-radius:5px;
    text-decoration:none;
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

<h2>🧾 Orders Management</h2>

<div class="card">

<form method="POST">

<select name="product_id" required>
<option value="">Select Product</option>
<?php
$p = $conn->query("SELECT * FROM products");
while($r = $p->fetch_assoc()){
    echo "<option value='{$r['id']}'>{$r['name']} (Stock: {$r['quantity']})</option>";
}
?>
</select>

<select name="customer_id" required>
<option value="">Select Customer</option>
<?php
$c = $conn->query("SELECT * FROM customers");
while($r = $c->fetch_assoc()){
    echo "<option value='{$r['id']}'>{$r['name']}</option>";
}
?>
</select>

<input type="number" name="quantity" placeholder="Quantity" required>

<button type="submit" name="add_order">➕ Place Order</button>

</form>

</div>

<h2 style="margin-top:30px;">📋 Order List</h2>

<table>

<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Customer</th>
    <th>Address</th>
    <th>Contact</th>
    <th>Qty</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php
$data = $conn->query("
SELECT 
o.id, 
p.name AS product, 
c.name AS customer, 
c.address, 
c.contact, 
o.quantity, 
o.created_at, 
o.product_id
FROM orders o
LEFT JOIN products p ON o.product_id = p.id
LEFT JOIN customers c ON o.customer_id = c.id
ORDER BY o.id DESC
");

while($row = $data->fetch_assoc()){
?>

<tr>
<form method="POST">

    <td><?= $row['id'] ?></td>
    <td><?= $row['product'] ?></td>
    <td><?= $row['customer'] ?></td>
    <td><?= $row['address'] ?></td>
    <td><?= $row['contact'] ?></td>

    <td>
        <input class="edit" type="number" name="quantity" value="<?= $row['quantity'] ?>">
    </td>

    <td>
        <input class="edit" type="date" name="date"
        value="<?= date('Y-m-d', strtotime($row['created_at'])) ?>">
    </td>

    <td>
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button name="update">Update</button>

        <a class="delete-btn"
           href="orders.php?delete=<?= $row['id'] ?>"
           onclick="return confirm('Delete this order? Stock will be restored!')">
           Delete
        </a>
    </td>

</form>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>