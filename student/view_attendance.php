<?php
session_start();
include("../config/db.php");

$student_id=$_SESSION['student_id'];

$query=mysqli_query($conn,
"SELECT * FROM attendance
WHERE student_id='$student_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="dashboard">

<h2>Attendance</h2>

<table>

<tr>
<th>Date</th>
<th>Status</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($query)){
?>

<tr>
<td><?php echo $row['attendance_date']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
