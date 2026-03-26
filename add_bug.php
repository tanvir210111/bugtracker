<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* USERS */
$users = mysqli_query($conn,"SELECT * FROM users");

/* SUBMIT */
if(isset($_POST['submit'])){

$title = $_POST['title'];
$description = $_POST['description'];
$priority = $_POST['priority'];
$severity = $_POST['severity'];
$status = $_POST['status'];
$assigned_to = $_POST['assigned_to'];

/* IMAGE */
$img = $_FILES['screenshot']['name'];
$tmp = $_FILES['screenshot']['tmp_name'];

if($img){
$img = time()."_".$img;
move_uploaded_file($tmp,"uploads/".$img);
}

/* INSERT */
mysqli_query($conn,"INSERT INTO bugs
(title,description,priority,severity,status,assigned_to,screenshot)
VALUES('$title','$description','$priority','$severity','$status','$assigned_to','$img')");

header("Location:view_bugs.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Bug</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root { --bg:#f4f6f9; --card:#fff; --text:#000; }
.dark { --bg:#121212; --card:#1e1e1e; --text:#fff; }

body { margin:0;font-family:Arial;background:var(--bg);color:var(--text); }

/* SIDEBAR */
.sidebar { width:240px;height:100vh;background:#1f2d3d;position:fixed;transition:0.3s; }
.sidebar.collapsed { width:70px; }
.sidebar a { display:flex;align-items:center;gap:10px;color:#ccc;padding:12px;text-decoration:none; }
.sidebar a:hover,.active { background:#2c3e50;color:white; }
.sidebar.collapsed span { display:none; }

/* TOPBAR */
.topbar { margin-left:240px;padding:15px;background:var(--card);display:flex;justify-content:space-between;transition:0.3s; }
.topbar.shift { margin-left:70px; }

/* MAIN */
.main { margin-left:240px;padding:20px;transition:0.3s; }
.main.shift { margin-left:70px; }

/* CARD */
.card { background:var(--card);padding:25px;border-radius:10px;max-width:900px;margin:auto; }

/* INPUT */
input, select, textarea {
width:100%; padding:10px; margin-top:5px;
border:1px solid #ccc; border-radius:6px;
}

.row { display:flex; gap:15px; }
.col { flex:1; }

/* BTN */
.btn {
background:#28a745; color:white;
padding:12px; border:none;
width:100%; border-radius:6px;
margin-top:15px; cursor:pointer;
}

/* UPLOAD BOX */
.upload-box {
border:2px dashed #ccc;
padding:20px;
text-align:center;
cursor:pointer;
margin-top:10px;
}

.upload-box img {
max-width:100px;
margin-top:10px;
border-radius:5px;
}

/* ICON */
.icon-btn { cursor:pointer;margin-right:15px; }
.avatar { width:32px;height:32px;border-radius:50%; }
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
<h2 style="color:white;padding:15px;">🐞 <span>BugTracker</span></h2>

<a href="dashboard.php"><i class="fas fa-home"></i><span>Dashboard</span></a>
<a href="view_bugs.php" class="active"><i class="fas fa-bug"></i><span>Bugs</span></a>
<a href="#"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
<a href="#"><i class="fas fa-calendar"></i><span>Calendar</span></a>
<a href="#"><i class="fas fa-folder"></i><span>Projects</span></a>

<hr>

<a href="#"><i class="fas fa-flag"></i><span>Milestones</span></a>
<a href="#"><i class="fas fa-clock"></i><span>Timesheet</span></a>
<a href="#"><i class="fas fa-comments"></i><span>Forum</span></a>
</div>

<!-- TOPBAR -->
<div class="topbar" id="topbar">

<div onclick="toggleSidebar()" class="icon-btn">
<i class="fas fa-bars"></i>
</div>

<div style="display:flex;align-items:center;">
<span class="icon-btn" onclick="toggleTheme()">
<i class="fas fa-moon"></i>
</span>

<img src="https://i.pravatar.cc/40" class="avatar">
<?= $_SESSION['user'] ?>
</div>

</div>

<!-- MAIN -->
<div class="main" id="main">

<div class="card">
<h2>➕ Add New Bug</h2>

<form method="POST" enctype="multipart/form-data">

<label>Title</label>
<input type="text" name="title" required>

<label>Description</label>
<textarea name="description" required></textarea>

<div class="row">
<div class="col">
<label>Priority</label>
<select name="priority">
<option>Low</option>
<option>Medium</option>
<option>High</option>
</select>
</div>

<div class="col">
<label>Severity</label>
<select name="severity">
<option>Minor</option>
<option>Major</option>
<option>Critical</option>
</select>
</div>
</div>

<div class="row">
<div class="col">
<label>Status</label>
<select name="status">
<option>Open</option>
<option>In Progress</option>
<option>Closed</option>
</select>
</div>

<div class="col">
<label>Assign To</label>
<select name="assigned_to">
<option value="">Select User</option>
<?php while($u=mysqli_fetch_assoc($users)){ ?>
<option value="<?= $u['email'] ?>">
<?= $u['name'] ?>
</option>
<?php } ?>
</select>
</div>
</div>

<label>Bug Screenshot</label>
<div class="upload-box" onclick="fileInput.click()">
<i class="fas fa-cloud-upload-alt"></i><br>
Click or Drag Image
<input type="file" name="screenshot" id="fileInput" hidden>
<img id="preview">
</div>

<button class="btn" name="submit">+ Add Bug</button>

</form>
</div>

</div>

<script>
function toggleSidebar(){
sidebar.classList.toggle("collapsed");
topbar.classList.toggle("shift");
main.classList.toggle("shift");
}

function toggleTheme(){
document.body.classList.toggle("dark");
}

/* IMAGE PREVIEW */
fileInput.onchange = evt=>{
let [file]=fileInput.files;
if(file){
preview.src=URL.createObjectURL(file);
}
}
</script>

</body>
</html>