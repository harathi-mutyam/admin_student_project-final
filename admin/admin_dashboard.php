<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
    Admin Dashboard
</div>

<div class="dashboard">

<div class="menu">

<a href="add_student.php">Add Student</a>

<a href="manage_marks.php">Manage Marks</a>

<a href="manage_attendance.php">Manage Attendance</a>

<a href="logout.php">Logout</a>

</div>

</div>

</body>
</html>
