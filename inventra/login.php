<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $q = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");

    if($q->num_rows > 0){
        $_SESSION['user'] = $u;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Inventra Login</title>

<style>
:root{
    --primary:#8d6e63;
    --bg-light: linear-gradient(135deg,#f5efe6,#d7c4b0);
    --bg-dark: linear-gradient(135deg,#15110e,#2b1d16);
}

/* BODY */
body{
    margin:0;
    font-family:Arial;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:var(--bg-light);
    overflow:hidden;
    position:relative;
    transition:0.4s;
}

/* DARK MODE */
body.dark{
    background:var(--bg-dark);
}

/* ORBS (MOVING BACKGROUND) */
.orb{
    position:absolute;
    width:320px;
    height:320px;
    border-radius:50%;
    filter:blur(90px);
    opacity:0.5;
    transition:0.1s;
}

.orb1{
    background:#8d6e63;
    top:10%;
    left:20%;
}

.orb2{
    background:#a1887f;
    bottom:10%;
    right:20%;
}

/* LOGIN BOX */
.login-box{
    width:340px;
    padding:30px;
    border-radius:18px;
    backdrop-filter:blur(12px);
    background:rgba(255,255,255,0.9);
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    text-align:center;
    animation:fadeIn 0.6s ease;
    z-index:2;
    position:relative;
}

body.dark .login-box{
    background:rgba(30,20,16,0.9);
    color:#f5f0e6;
}

/* TITLE */
h2{
    margin-bottom:20px;
    color:var(--primary);
}

/* INPUT */
input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:var(--primary);
    transform:scale(1.02);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    margin-top:10px;
    background:var(--primary);
    border:none;
    color:white;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
}

/* ERROR */
.error{
    background:#e74c3c;
    color:white;
    padding:8px;
    border-radius:8px;
    font-size:13px;
    margin-bottom:10px;
    animation:shake 0.3s;
}

/* SHOW PASS */
.show-pass{
    display:flex;
    align-items:center;
    justify-content:flex-start;
    font-size:13px;
    gap:5px;
}

/* MODE BUTTON */
.toggle-mode{
    position:absolute;
    top:20px;
    right:20px;
    background:white;
    padding:8px 12px;
    border-radius:20px;
    cursor:pointer;
    font-size:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
    z-index:3;
}

body.dark .toggle-mode{
    background:#2b1d16;
    color:#fff;
}

/* ANIMATIONS */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

@keyframes shake{
    0%{transform:translateX(0);}
    25%{transform:translateX(-5px);}
    50%{transform:translateX(5px);}
    75%{transform:translateX(-5px);}
    100%{transform:translateX(0);}
}
</style>

</head>

<body>

<!-- BACKGROUND ORBS -->
<div class="orb orb1"></div>
<div class="orb orb2"></div>

<!-- MODE TOGGLE -->
<div class="toggle-mode" onclick="toggleMode()">🌙 Dark</div>

<div class="login-box">

<h2>Inventra Login</h2>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST">

<input name="username" placeholder="Username" required>

<input type="password" id="password" name="password" placeholder="Password" required>

<div class="show-pass">
    <input type="checkbox" onclick="togglePass()"> Show Password
</div>

<button name="login">Login</button>

</form>

</div>

<script>
function togglePass(){
    const pass = document.getElementById("password");
    pass.type = (pass.type === "password") ? "text" : "password";
}

function toggleMode(){
    document.body.classList.toggle("dark");
}

/* CURSOR PARALLAX EFFECT */
document.addEventListener("mousemove", (e) => {

    let x = (e.clientX / window.innerWidth - 0.5) * 40;
    let y = (e.clientY / window.innerHeight - 0.5) * 40;

    document.querySelector(".orb1").style.transform =
        `translate(${x}px, ${y}px)`;

    document.querySelector(".orb2").style.transform =
        `translate(${-x}px, ${-y}px)`;

});
</script>

</body>
</html>