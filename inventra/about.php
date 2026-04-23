<!DOCTYPE html>
<html>
<head>
    <title>About</title>

    <style>
        :root {
            --bg:#f5f1eb;
            --text:#3e2c23;
            --primary:#6f4e37;
            --card:#ffffff;
        }

        body.dark {
            --bg:#1a1410;
            --text:#f5f1eb;
            --primary:#c8a27c;
            --card:#2a211b;
        }

        body {
            margin:0;
            font-family:'Segoe UI', Arial;
            background:var(--bg);
            color:var(--text);
            transition:0.3s;
        }

        .content {
            padding:60px 20px;
            max-width:1000px;
            margin:auto;
        }

        .hero {
            text-align:center;
            margin-bottom:40px;
        }

        .hero h1 {
            font-size:42px;
        }

        .hero p {
            opacity:0.8;
        }

        .card {
            background:var(--card);
            padding:25px;
            border-radius:15px;
            margin-bottom:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .foods {
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(150px,1fr));
            gap:15px;
            margin-top:15px;
        }

        .food-item {
            text-align:center;
            padding:15px;
            border-radius:12px;
            background:rgba(0,0,0,0.05);
        }

        body.dark .food-item {
            background:rgba(255,255,255,0.05);
        }

        .food-item span {
            font-size:30px;
            display:block;
            margin-bottom:5px;
        }

        .highlight {
            color:var(--primary);
            font-weight:bold;
        }

        .dark-toggle {
            position:fixed;
            top:15px;
            right:15px;
            background:var(--primary);
            color:white;
            border:none;
            padding:10px 14px;
            border-radius:50px;
            cursor:pointer;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<button class="dark-toggle" onclick="toggleDark()">🌙</button>

<div class="content">

    <div class="hero">
        <h1>🍔 About Our Food Store</h1>
        <p>Delicious street food, made simple and fast</p>
    </div>

    <div class="card">
        <h2>🔥 What We Serve</h2>

        <div class="foods">
            <div class="food-item">
                <span>🍔</span>
                Burger
            </div>
            <div class="food-item">
                <span>🍟</span>
                Fries
            </div>
            <div class="food-item">
                <span>🌭</span>
                Footlong
            </div>
            <div class="food-item">
                <span>🧀</span>
                Nachos
            </div>
        </div>

        <p style="margin-top:15px;">
            We serve your favorite <span class="highlight">quick bites</span> that are perfect anytime — 
            whether you're craving snacks or a full meal.
        </p>
    </div>

    <div class="card">
        <h2>⚡ Why Choose Us</h2>
        <p>
            ✔ Freshly prepared food <br>
            ✔ Fast ordering system <br>
            ✔ No login required — just order and enjoy
        </p>
    </div>

    <div class="card">
        <h2>🎯 Our Mission</h2>
        <p>
            To deliver <span class="highlight">simple, tasty, and affordable food</span> 
            with a smooth online ordering experience.
        </p>
    </div>

</div>

<script>
function toggleDark() {
    document.body.classList.toggle("dark");
    localStorage.setItem("theme", document.body.classList.contains("dark") ? "dark" : "light");
}

if(localStorage.getItem("theme") === "dark"){
    document.body.classList.add("dark");
}
</script>

</body>
</html>