<?php
session_start();
$conn = mysqli_connect("localhost","root","","bugtracker");

$msg="";

/* LOGIN */
if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $u=mysqli_fetch_assoc($res);

    if($u && (password_verify($pass,$u['password']) || $pass==$u['password'])){
        
        $_SESSION['user']=$u['email'];
        $_SESSION['role']=$u['role']; // 🔥 FIX LINE

        if(isset($_POST['remember'])){
            setcookie("user",$u['email'],time()+86400*30);
        }

        header("Location: dashboard.php");
        exit();

    }else{
        $msg="Wrong email or password";
    }
}

/* REGISTER */
if(isset($_POST['register'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

    mysqli_query($conn,"INSERT INTO users(name,email,password,role) 
    VALUES('$name','$email','$pass','User')");

    $msg="Account created!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>BugTracker Auth</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
margin:0;
background:#0a0a0a;
font-family:sans-serif;
overflow:hidden;
}

/* PARTICLES */
canvas{
position:fixed;
z-index:0;
}

/* CONTAINER */
.container{
position:relative;
z-index:2;
width:850px;
margin:100px auto;
display:flex;
border-radius:15px;
overflow:hidden;
animation:neon 2s infinite alternate;
}

/* NEON */
@keyframes neon{
from{box-shadow:0 0 20px #ff3c00;}
to{box-shadow:0 0 60px #ff6a00;}
}

/* SWITCH */
.switch{
flex-direction:row-reverse;
}

/* LEFT */
.left-panel{
width:50%;
background:linear-gradient(135deg,#ff6a00,#ff3c00);
color:white;
padding:40px;
display:flex;
flex-direction:column;
justify-content:center;
}

/* RIGHT */
.right-panel{
width:50%;
background:#111;
padding:40px;
color:white;
transition:.4s;
}

/* DARK */
.dark{
filter:brightness(0.2);
}

/* INPUT */
.input-box{
position:relative;
margin:20px 0;
}

.input-box input{
width:100%;
padding:10px;
background:transparent;
border:none;
border-bottom:1px solid #aaa;
color:#fff;
}

.input-box label{
position:absolute;
top:10px;
left:0;
color:#aaa;
transition:.3s;
}

.input-box input:focus ~ label,
.input-box input:valid ~ label{
top:-10px;
font-size:12px;
color:#ff3c00;
}

/* BUTTON */
.btn{
width:100%;
padding:10px;
border:none;
border-radius:20px;
background:#ff3c00;
color:white;
cursor:pointer;
}

/* LINKS */
a{
color:#ff9800;
font-weight:bold;
text-decoration:none;
}
a:hover{
color:#ffd54f;
}

/* SOCIAL */
.social{
margin-top:10px;
}
.social i{
margin:6px;
cursor:pointer;
}

/* MSG */
.msg{
color:red;
margin-bottom:10px;
}

/* HIDE */
#registerBox,#forgotBox{display:none;}

/* LAMP */
.lamp{
width:45px;
height:70px;
background:#555;
border-radius:50% 50% 40% 40%;
cursor:pointer;
margin-top:20px;
transition:.3s;
}

/* ON */
.lamp.on{
background:#ffd54a;
box-shadow:0 0 50px #ffd54a,0 0 100px #ff9800;
}
</style>
</head>

<body>

<canvas id="bg"></canvas>

<div class="container">

<!-- LEFT -->
<div class="left-panel">
<h2 id="titleText">WELCOME BACK!</h2>
<p id="descText">Fix your bugs faster 🚀</p>

<div class="lamp" onclick="toggleLamp()"></div>
<p>Click Lamp 💡</p>
</div>

<!-- RIGHT -->
<div class="right-panel dark" id="formBox">

<?php if(!empty($msg) && isset($_POST['login'])) echo "<div class='msg'>$msg</div>"; ?>

<!-- LOGIN -->
<div id="loginBox">
<h2>Login</h2>

<form method="POST">
<div class="input-box">
<input type="email" name="email" required>
<label>Email</label>
</div>

<div class="input-box">
<input type="password" name="password" required>
<label>Password</label>
</div>

<label><input type="checkbox" name="remember"> Remember me</label>

<button class="btn" name="login">Login</button>
</form>

<p>Don't have account? <a href="#" onclick="showRegister()">Sign Up</a></p>
<p><a href="#" onclick="showForgot()">Forgot Password?</a></p>

<p>Login with</p>
<div class="social">
<i class="fab fa-google"></i>
<i class="fab fa-facebook"></i>
<i class="fab fa-linkedin"></i>
<i class="fab fa-github"></i>
</div>

</div>

<!-- REGISTER -->
<div id="registerBox">
<h2>Register</h2>

<form method="POST">
<div class="input-box">
<input type="text" name="name" required>
<label>Username</label>
</div>

<div class="input-box">
<input type="email" name="email" required>
<label>Email</label>
</div>

<div class="input-box">
<input type="password" name="password" required>
<label>Password</label>
</div>

<button class="btn" name="register">Register</button>
</form>

<p>Already have account? <a href="#" onclick="showLogin()">Login</a></p>

<p>Sign up with</p>
<div class="social">
<i class="fab fa-google"></i>
<i class="fab fa-facebook"></i>
<i class="fab fa-linkedin"></i>
<i class="fab fa-github"></i>
</div>

</div>

<!-- FORGOT -->
<div id="forgotBox">
<h2>Reset Password</h2>

<form>
<input type="email" placeholder="Email">
<button class="btn">Send OTP</button>
</form>

<p><a href="#" onclick="showLogin()">Back</a></p>
</div>

</div>

</div>

<script>
function showRegister(){
document.querySelector(".container").classList.add("switch");

loginBox.style.display="none";
registerBox.style.display="block";

titleText.innerText="JOIN BUG HUNTERS!";
descText.innerText="Track bugs like a pro 🐞";
}

function showLogin(){
document.querySelector(".container").classList.remove("switch");

loginBox.style.display="block";
registerBox.style.display="none";
forgotBox.style.display="none";

titleText.innerText="WELCOME BACK!";
descText.innerText="Fix your bugs faster 🚀";
}

function showForgot(){
loginBox.style.display="none";
forgotBox.style.display="block";
}

/* LAMP */
function toggleLamp(){
let lamp=document.querySelector(".lamp");
let form=document.getElementById("formBox");

lamp.classList.toggle("on");

if(lamp.classList.contains("on")){
form.classList.remove("dark");
}else{
form.classList.add("dark");
}
}

/* PARTICLES */
let c=document.getElementById("bg");
let ctx=c.getContext("2d");
c.width=window.innerWidth;
c.height=window.innerHeight;

let p=[];
for(let i=0;i<80;i++){
p.push({x:Math.random()*c.width,y:Math.random()*c.height,dx:Math.random()-0.5,dy:Math.random()-0.5});
}

function draw(){
ctx.clearRect(0,0,c.width,c.height);

p.forEach(pt=>{
pt.x+=pt.dx;
pt.y+=pt.dy;

if(pt.x<0||pt.x>c.width) pt.dx*=-1;
if(pt.y<0||pt.y>c.height) pt.dy*=-1;

ctx.fillStyle="#ff3c00";
ctx.fillRect(pt.x,pt.y,2,2);
});

requestAnimationFrame(draw);
}
draw();
</script>

</body>
</html>