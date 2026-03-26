<?php
$conn = mysqli_connect("localhost", "root", "", "bugtracker");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>