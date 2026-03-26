<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login_regester.php");
    exit();
}

/* FILTER */
$where = "WHERE 1";

if(isset($_GET['search']) && $_GET['search'] != ''){
    $search = $_GET['search'];
    $where .= " AND title LIKE '%$search%'";
}

if(isset($_GET['status']) && $_GET['status'] != ''){
    $status = $_GET['status'];
    $where .= " AND status='$status'";
}

if(isset($_GET['priority']) && $_GET['priority'] != ''){
    $priority = $_GET['priority'];
    $where .= " AND priority='$priority'";
}

/* ORDER */
$bugs = mysqli_query($conn,"SELECT * FROM bugs $where ORDER BY id ASC");

/* NOTIFICATION */
$noti_count = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM notifications 
WHERE user_email='{$_SESSION['user']}' AND is_read=0"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>All Bugs</title>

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

/* TABLE */
table { width:100%; border-collapse:collapse; background:var(--card); }
th, td { padding:10px; border-bottom:1px solid #ddd; text-align:center; }
th { background:#2c3e50;color:white; }

/* BUTTON */
.btn { padding:6px 10px;border:none;border-radius:5px;color:white;cursor:pointer;text-decoration:none; }
.edit { background:#007bff; }
.delete { background:#dc3545; }
.add { background:#28a745; }

/* ACTION */
.action-btns {
display:flex;
gap:5px;
justify-content:center;
}

/* FILTER */
.filter { margin:15px 0; display:flex; gap:10px; flex-wrap:wrap; }

/* AVATAR */
.avatar { width:32px;height:32px;border-radius:50%; }

/* ICON */
.icon-btn { cursor:pointer;margin-right:15px; }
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

<span class="icon-btn">
<i class="fas fa-bell"></i> <?= $noti_count ?>
</span>

<img src="https://i.pravatar.cc/40" class="avatar">
<?= $_SESSION['user'] ?>
</div>

</div>

<!-- MAIN -->
<div class="main" id="main">

<h2>All Bugs</h2>

<a href="add_bug.php" class="btn add">+ Add Bug</a>

<form method="GET" class="filter">
<input type="text" name="search" placeholder="Search title...">

<select name="status">
<option value="">All Status</option>
<option>Open</option>
<option>In Progress</option>
<option>Closed</option>
</select>

<select name="priority">
<option value="">All Priority</option>
<option>Low</option>
<option>Medium</option>
<option>High</option>
</select>

<button class="btn edit">Filter</button>
<a href="view_bugs.php" class="btn delete">Reset</a>
</form>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Priority</th>
<th>Severity</th>
<th>Status</th>
<th>Assigned</th>
<th>Screenshot</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($bugs)){ 
$status = strtolower(trim($row['status']));
?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['title'] ?></td>
<td><?= $row['description'] ?></td>

<td><span style="background:green;color:white;padding:5px;border-radius:5px;"><?= $row['priority'] ?></span></td>
<td><span style="background:#17a2b8;color:white;padding:5px;border-radius:5px;"><?= $row['severity'] ?></span></td>

<td>
<?php
if($status=='open'){
echo "<span style='background:#28a745;color:white;padding:5px;border-radius:5px;'>Open</span>";
}
elseif($status=='in progress'){
echo "<span style='background:#ffc107;color:black;padding:5px;border-radius:5px;'>In Progress</span>";
}
else{
echo "<span style='background:#dc3545;color:white;padding:5px;border-radius:5px;'>Closed</span>";
}
?>
</td>

<td><?= $row['assigned_to'] ?></td>

<td>
<?php if(!empty($row['screenshot']) && file_exists("uploads/".$row['screenshot'])){ ?>
<img src="uploads/<?= $row['screenshot'] ?>" width="60" style="border-radius:5px;">
<?php } else { ?>
<span style="color:gray;">No Image</span>
<?php } ?>
</td>

<td class="action-btns">

<a href="edit_bug.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>

<?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'){ ?>
<a href="delete_bug.php?id=<?= $row['id'] ?>" class="btn delete">Delete</a>
<?php } else { ?>
<button onclick="alert('Only admin can delete')" class="btn delete">Delete</button>
<?php } ?>

</td>

</tr>

<?php } ?>

</table>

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
</script>

</body>
</html>