<!DOCTYPE html>
<html>
<head>
    <title>Home</title>

    <style>
        :root {
            --bg: #f5f1eb;
            --text: #3e2c23;
            --primary: #6f4e37;
            --card: #ffffff;
        }

        body.dark {
            --bg: #1a1410;
            --text: #f5f1eb;
            --primary: #c8a27c;
            --card: #2a211b;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: 0.3s;
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 120px 20px;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.4)),
                        url('https://images.unsplash.com/photo-1515165562835-c3b8c6b5d8bb');
            background-size: cover;
            background-position: center;
            color: white;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn:hover {
            opacity: 0.8;
        }

        /* DARK MODE BUTTON */
        .dark-toggle {
            position: fixed;
            top: 15px;
            right: 15px;
            background: var(--primary);
            border: none;
            color: white;
            padding: 10px 15px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<button class="dark-toggle" onclick="toggleDark()">🌙</button>

<div class="hero">
    <h1>Welcome to My Store 🛒</h1>
    <p>Shop freely, no login required</p>
    <a href="webproducts.php" class="btn">Browse Products</a>
</div>

<script>
    function toggleDark() {
        document.body.classList.toggle("dark");
        localStorage.setItem("theme", document.body.classList.contains("dark") ? "dark" : "light");
    }

    // Save theme kahit refresh
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark");
    }
</script>

</body>
</html>