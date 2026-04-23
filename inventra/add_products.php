<?php include 'auth.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body{
    font-family: Arial;
    margin:0;
    padding:0;
    background:#15110e;
    color:#f5f0e6;
}

/* CENTER */
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* CARD */
.card{
    width:420px;
    background:#2a1e18;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    border:1px solid #3b2a21;
}

/* HEADER INSIDE CARD */
.card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

h2{
    margin:0;
}

/* INPUTS */
input, textarea{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #4e342e;
    border-radius:8px;
    font-size:14px;
    background:#1f1612;
    color:#f5f0e6;
}

textarea{
    resize:none;
    height:80px;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    margin-top:10px;
    background:#8d6e63;
    border:none;
    color:white;
    font-size:16px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#a1887f;
}

/* BACK LINK */
.back{
    display:block;
    text-align:center;
    margin-top:10px;
    text-decoration:none;
    color:#b0a59a;
    font-size:14px;
}

.back:hover{
    color:#fff;
}

/* MODE BUTTON (INSIDE CARD) */
.mode-btn{
    padding:6px 10px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    background:#8d6e63;
    color:white;
    font-size:12px;
}

.mode-btn:hover{
    background:#a1887f;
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

body.light-mode .back{
    color:#5a4636;
}
</style>

</head>

<body>

<div class="container">

<div class="card">

<!-- HEADER INSIDE CARD -->
<div class="card-header">
    <h2>➕ Add New Product</h2>

    <button class="mode-btn" onclick="toggleMode()">🌙</button>
</div>

<form method="POST" action="save_product.php" enctype="multipart/form-data">

<input name="name" placeholder="Product Name" required>

<input name="category" placeholder="Category">

<textarea name="description" placeholder="Product Description"></textarea>

<input name="quantity" type="number" placeholder="Quantity">

<input name="price" type="number" step="0.01" placeholder="Price">

<input type="file" name="image" accept="image/*" required>

<button type="submit">Save Product</button>

</form>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

</div>

</div>

<script>
function toggleMode(){
    document.body.classList.toggle("light-mode");

    let btn = document.querySelector(".mode-btn");

    if(document.body.classList.contains("light-mode")){
        btn.innerHTML = "☀";
    } else {
        btn.innerHTML = "🌙";
    }
}
</script>

</body>
</html>