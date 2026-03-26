<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

/* FETCH BUG */
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM bugs WHERE id=$id"));

/* USERS */
$users = mysqli_query($conn,"SELECT * FROM users");

/* UPDATE */
if(isset($_POST['update'])){

$title = $_POST['title'];
$description = $_POST['description'];
$priority = $_POST['priority'];
$severity = $_POST['severity'];
$status = $_POST['status'];
$assigned_to = $_POST['assigned_to'];

$img = $data['screenshot'];

/* NEW IMAGE */
if(!empty($_FILES['screenshot']['name'])){
$new = time()."_".$_FILES['screenshot']['name'];
move_uploaded_file($_FILES['screenshot']['tmp_name'],"uploads/".$new);
$img = $new;
}

/* UPDATE QUERY */
mysqli_query($conn,"UPDATE bugs SET
title='$title',
description='$description',
priority='$priority',
severity='$severity',
status='$status',
assigned_to='$assigned_to',
screenshot='$img'
WHERE id=$id");

header("Location:view_bugs.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Bug</title>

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
padding:12px;
border:none;
width:100%;
border-radius:6px;
margin-top:15px;
cursor:pointer;
}

.update { background:#007bff;color:white; }
.back { background:#6c757d;color:white;text-decoration:none;display:block;text-align:center;margin-top:10px; }

/* IMAGE */
.upload-box {
border:2px dashed #ccc;
padding:20px;
text-align:center;
cursor:pointer;
margin-top:10px;
}

.upload-box img {
max-width:120px;
margin-top:10px;
border-radius:5px;
}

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
<h2>✏️ Edit Bug</h2>

<form method="POST" enctype="multipart/form-data">

<label>Title</label>
<input type="text" name="title" value="<?= $data['title'] ?>" required>

<label>Description</label>
<textarea name="description" required><?= $data['description'] ?></textarea>

<div class="row">
<div class="col">
<label>Priority</label>
<select name="priority">
<option <?= $data['priority']=='Low'?'selected':'' ?>>Low</option>
<option <?= $data['priority']=='Medium'?'selected':'' ?>>Medium</option>
<option <?= $data['priority']=='High'?'selected':'' ?>>High</option>
</select>
</div>

<div class="col">
<label>Severity</label>
<select name="severity">
<option <?= $data['severity']=='Minor'?'selected':'' ?>>Minor</option>
<option <?= $data['severity']=='Major'?'selected':'' ?>>Major</option>
<option <?= $data['severity']=='Critical'?'selected':'' ?>>Critical</option>
</select>
</div>
</div>

<div class="row">
<div class="col">
<label>Status</label>
<select name="status">
<option <?= $data['status']=='Open'?'selected':'' ?>>Open</option>
<option <?= $data['status']=='In Progress'?'selected':'' ?>>In Progress</option>
<option <?= $data['status']=='Closed'?'selected':'' ?>>Closed</option>
</select>
</div>

<div class="col">
<label>Assign To</label>
<select name="assigned_to">
<?php while($u=mysqli_fetch_assoc($users)){ ?>
<option value="<?= $u['email'] ?>" <?= $data['assigned_to']==$u['email']?'selected':'' ?>>
<?= $u['name'] ?>
</option>
<?php } ?>
</select>
</div>
</div>

<label>Current Screenshot</label><br>
<?php if($data['screenshot']){ ?>
<img src="uploads/<?= $data['screenshot'] ?>" width="120">
<?php } ?>

<div class="upload-box" onclick="fileInput.click()">
<i class="fas fa-cloud-upload-alt"></i><br>
Drag & Drop Image OR Click
<input type="file" name="screenshot" id="fileInput" hidden>
<img id="preview">
</div>

<button class="btn update" name="update">Update Bug</button>

<a href="view_bugs.php" class="back">Back</a>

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

/* PREVIEW */
fileInput.onchange = evt=>{
let [file]=fileInput.files;
if(file){
preview.src=URL.createObjectURL(file);
}
}
</script>

</body>
</html>