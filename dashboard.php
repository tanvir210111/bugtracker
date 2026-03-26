<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* STATUS */
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM bugs"))['t'];
$open = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as o FROM bugs WHERE status='Open'"))['o'];
$progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as p FROM bugs WHERE status='In Progress'"))['p'];
$closed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM bugs WHERE status='Closed'"))['c'];

/* PRIORITY */
$pq = mysqli_query($conn,"SELECT priority, COUNT(*) total FROM bugs GROUP BY priority");
$priority = ['Low'=>0,'Medium'=>0,'High'=>0];
while($r=mysqli_fetch_assoc($pq)){ $priority[$r['priority']]=$r['total']; }

/* SEVERITY */
$sq = mysqli_query($conn,"SELECT severity, COUNT(*) total FROM bugs GROUP BY severity");
$severity = ['Minor'=>0,'Major'=>0,'Critical'=>0];
while($r=mysqli_fetch_assoc($sq)){ $severity[$r['severity']]=$r['total']; }

/* MONTHLY */
$m = mysqli_query($conn,"
SELECT MONTH(created_at) m, MONTHNAME(created_at) month, COUNT(*) total 
FROM bugs GROUP BY m, month ORDER BY m");

$months=[]; $counts=[];
while($r=mysqli_fetch_assoc($m)){
    $months[]=$r['month'];
    $counts[]=$r['total'];
}

/* NOTIFICATION */
$noti_count = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM notifications 
WHERE user_email='{$_SESSION['user']}' AND is_read=0"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

/* CARDS */
.cards { display:flex;gap:15px;flex-wrap:wrap; }
.card { background:var(--card);padding:20px;border-radius:8px;flex:1;min-width:180px; }

/* CHART */
.chart-box { max-width:500px;height:300px;margin:auto; }

h5 { font-weight:bold;margin-top:20px; }

.dropdown-box { display:none;position:absolute;right:0;top:40px;background:var(--card);width:250px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.2);padding:10px; }

.avatar { width:32px;height:32px;border-radius:50%; }
.icon-btn { cursor:pointer;margin-right:15px; }
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
<h2 style="color:white;padding:15px;">🐞 <span>BugTracker</span></h2>

<a href="dashboard.php" class="active"><i class="fas fa-home"></i><span>Dashboard</span></a>
<a href="view_bugs.php"><i class="fas fa-bug"></i><span>Bugs</span></a>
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

<div style="position:relative; display:flex; align-items:center;">

<span class="icon-btn" onclick="toggleTheme()"><i class="fas fa-moon"></i></span>

<span class="icon-btn" onclick="toggleNotify(event)">
<i class="fas fa-bell"></i> <?= $noti_count ?>
</span>

<div id="notifyBox" class="dropdown-box">
<b>Notifications</b><hr>
<?php
$list = mysqli_query($conn,"SELECT * FROM notifications WHERE user_email='{$_SESSION['user']}' ORDER BY id DESC LIMIT 5");
while($n=mysqli_fetch_assoc($list)){
echo "<p>• ".$n['message']."</p>";
}
?>
</div>

<span class="icon-btn" onclick="toggleProfile(event)">
<img src="https://i.pravatar.cc/40" class="avatar">
<?= $_SESSION['user'] ?>
</span>

<div id="profileBox" class="dropdown-box">
<a href="logout.php" style="color:red;">Logout</a>
</div>

</div>
</div>

<!-- MAIN -->
<div class="main" id="main">

<div class="cards">
<div class="card"><h4>Total</h4><h2><?= $total ?></h2></div>
<div class="card"><h4>Open</h4><h2 style="color:green"><?= $open ?></h2></div>
<div class="card"><h4>In Progress</h4><h2 style="color:orange"><?= $progress ?></h2></div>
<div class="card"><h4>Closed</h4><h2 style="color:red"><?= $closed ?></h2></div>
</div>

<div class="card">
<h4>Bug Analytics</h4>

<h5>Status</h5>
<div class="chart-box"><canvas id="statusChart"></canvas></div>

<h5>Priority</h5>
<div class="chart-box"><canvas id="priorityChart"></canvas></div>

<h5>Severity</h5>
<div class="chart-box"><canvas id="severityChart"></canvas></div>

<h5>Monthly</h5>
<div class="chart-box"><canvas id="monthlyChart"></canvas></div>

<br>
<a href="?export=1" style="background:#28a745;color:white;padding:8px 12px;border-radius:5px;text-decoration:none;">⬇ Export CSV</a>

</div>

</div>

<script>
function toggleSidebar(){
document.getElementById("sidebar").classList.toggle("collapsed");
document.getElementById("topbar").classList.toggle("shift");
document.getElementById("main").classList.toggle("shift");
}

function toggleTheme(){
document.body.classList.toggle("dark");
localStorage.setItem("mode",document.body.classList.contains("dark")?"dark":"light");
}

window.onload=function(){
if(localStorage.getItem("mode")==="dark") document.body.classList.add("dark");
}

function toggleNotify(e){
e.stopPropagation();
let box=document.getElementById("notifyBox");
let profile=document.getElementById("profileBox");
box.style.display=box.style.display==="block"?"none":"block";
profile.style.display="none";
}

function toggleProfile(e){
e.stopPropagation();
let box=document.getElementById("profileBox");
let notify=document.getElementById("notifyBox");
box.style.display=box.style.display==="block"?"none":"block";
notify.style.display="none";
}

window.onclick=function(){
document.getElementById("notifyBox").style.display="none";
document.getElementById("profileBox").style.display="none";
}

/* AUTO REFRESH */
setInterval(()=>{location.reload();},30000);

/* CHARTS */
new Chart(document.getElementById("statusChart"),{
type:'doughnut',
data:{labels:['Open','In Progress','Closed'],
datasets:[{data:[<?= $open ?>,<?= $progress ?>,<?= $closed ?>],
backgroundColor:['#28a745','#ffc107','#dc3545']}]}
});

new Chart(document.getElementById("priorityChart"),{
type:'pie',
data:{labels:['Low','Medium','High'],
datasets:[{data:[<?= $priority['Low'] ?>,<?= $priority['Medium'] ?>,<?= $priority['High'] ?>],
backgroundColor:['#17a2b8','#6f42c1','#fd7e14']}]}
});

new Chart(document.getElementById("severityChart"),{
type:'bar',
data:{labels:['Minor','Major','Critical'],
datasets:[{data:[<?= $severity['Minor'] ?>,<?= $severity['Major'] ?>,<?= $severity['Critical'] ?>],
backgroundColor:['#20c997','#ffc107','#e83e8c']}]}
});

new Chart(document.getElementById("monthlyChart"),{
type:'line',
data:{labels:<?= json_encode($months) ?>,
datasets:[{data:<?= json_encode($counts) ?>,
borderColor:'#007bff',
backgroundColor:'rgba(0,123,255,0.2)',
fill:true,
tension:0.4}]}
});
</script>

</body>
</html>

<?php
if(isset($_GET['export'])){
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=bugs.csv");

$out=fopen("php://output","w");
fputcsv($out,['ID','Title','Status']);

$res=mysqli_query($conn,"SELECT * FROM bugs");
while($row=mysqli_fetch_assoc($res)){
fputcsv($out,[$row['id'],$row['title'],$row['status']]);
}
fclose($out);
exit();
}
?>