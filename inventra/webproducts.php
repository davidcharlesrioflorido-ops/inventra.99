<?php
include 'config.php';
$result = $conn->query("SELECT id, name, description, price, quantity, image FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>

<style>
body {
    font-family: Arial;
    margin:0;
    background:#f5f1eb;
}

/* NAVBAR */
nav {
    background:#222;
    padding:15px 20px;
    display:flex;
    gap:20px;
    align-items:center;
}

nav a {
    color:white;
    text-decoration:none;
    font-weight:bold;
    transition:0.2s;
}

nav a:hover {
    color:#4CAF50;
}

/* PRODUCTS */
.container {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(250px,1fr));
    gap:20px;
    padding:20px;
}

.card {
    background:#fff;
    padding:15px;
    border-radius:10px;
}

.card img {
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:8px;
}

.price {
    font-weight:bold;
    color:#6f4e37;
    font-size:18px;
}

.btn {
    width:100%;
    padding:10px;
    border:none;
    background:#6f4e37;
    color:white;
    border-radius:8px;
    cursor:pointer;
    margin-top:10px;
}

.disabled {
    background:gray;
    pointer-events:none;
}

/* MODAL */
#buyModal {
    display:none;
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:#0008;
    justify-content:center;
    align-items:center;
}

.modal-box {
    background:#fff;
    padding:20px;
    width:320px;
    border-radius:10px;
    position:relative;
}

.close {
    position:absolute;
    right:10px;
    cursor:pointer;
}
</style>
</head>

<body>

<!-- NAVBAR ADDED -->
<nav>
    <a href="shop.php">Home</a>
    <a href="webproducts.php">Products</a>
    <a href="about.php">About</a>
</nav>

<div class="container">

<?php while ($row = $result->fetch_assoc()) { ?>

<div class="card">

    <img src="<?= htmlspecialchars($row['image'] ?: 'https://via.placeholder.com/300') ?>">

    <h3><?= htmlspecialchars($row['name']) ?></h3>
    <p><?= htmlspecialchars($row['description']) ?></p>

    <div class="price">₱<?= $row['price'] ?></div>

    <div>Stock: <?= $row['quantity'] ?></div>

    <button
        class="btn <?= $row['quantity'] <= 0 ? 'disabled' : '' ?>"
        <?= $row['quantity'] <= 0 ? 'disabled' : '' ?>
        onclick="openBuyModal(<?= $row['id'] ?>, '<?= $row['name'] ?>', <?= $row['quantity'] ?>)">

        <?= $row['quantity'] <= 0 ? 'Out of Stock' : 'Buy Now' ?>
    </button>

</div>

<?php } ?>

</div>

<!-- MODAL -->
<div id="buyModal">
    <div class="modal-box">

        <span class="close" onclick="closeBuyModal()">✖</span>

        <h3 id="productTitle"></h3>

        <form method="POST" action="buy.php">

            <input type="hidden" name="product_id" id="product_id">

            <input type="text" name="name" placeholder="Name" required><br><br>
            <input type="text" name="address" placeholder="Address" required><br><br>
            <input type="text" name="contact" placeholder="Contact" required><br><br>

            <label>Quantity:</label><br>
            <input type="number" name="quantity" id="buy_quantity" min="1" value="1" required><br><br>

            <button class="btn">Confirm Buy</button>

        </form>

    </div>
</div>

<script>
function openBuyModal(id, name, stock){
    document.getElementById("buyModal").style.display = "flex";
    document.getElementById("product_id").value = id;
    document.getElementById("productTitle").innerText = "Buy: " + name;

    let qty = document.getElementById("buy_quantity");
    qty.value = 1;
    qty.max = stock;
}

function closeBuyModal(){
    document.getElementById("buyModal").style.display = "none";
}
</script>

</body>
</html>