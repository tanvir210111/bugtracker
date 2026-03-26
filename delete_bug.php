<?php
session_start();
include("config/db.php");

/* LOGIN CHECK */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

/* 🔐 ADMIN CHECK */
if ($_SESSION['role'] != 'admin') {
    echo "<script>
        alert('❌ Only admin can delete bugs!');
        window.location='view_bugs.php';
    </script>";
    exit();
}

/* ID CHECK */
if (!isset($_GET['id'])) {
    header("Location: view_bugs.php");
    exit();
}

$id = intval($_GET['id']);

/* FETCH BUG */
$result = mysqli_query($conn, "SELECT screenshot FROM bugs WHERE id=$id");
$bug = mysqli_fetch_assoc($result);

/* DELETE IMAGE */
if (!empty($bug['screenshot']) && file_exists($bug['screenshot'])) {
    unlink($bug['screenshot']);
}

/* DELETE BUG */
mysqli_query($conn, "DELETE FROM bugs WHERE id=$id");

/* 🔔 NOTIFICATION */
$msg = "🗑 Bug deleted (ID: $id)";
mysqli_query($conn,
"INSERT INTO notifications (message, user_email)
VALUES ('$msg','{$_SESSION['user']}')");

/* SUCCESS REDIRECT */
header("Location: view_bugs.php");
exit();
?>