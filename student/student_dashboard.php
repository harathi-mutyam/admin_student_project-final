<?php
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="navbar">
Student Dashboard
</div>

<div class="dashboard">

<div class="menu">

<a href="view_marks.php">View Marks</a>

<a href="view_attendance.php">View Attendance</a>

<a href="logout.php">Logout</a>

</div>

</div>

</body>
</html>
