<?php
session_start();

include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

if(isset($_POST['save'])){

    $student_id = $_POST['student_id'];
    $attendance_date = $_POST['attendance_date'];
    $status = $_POST['status'];

    mysqli_query($conn,
    "INSERT INTO attendance(student_id,attendance_date,status)
    VALUES('$student_id','$attendance_date','$status')");

    echo "<script>alert('Attendance Saved')</script>";
}

$students = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Attendance</title>

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="navbar">
    Manage Attendance
</div>

<div class="container">

<h2>Add Attendance</h2>

<form method="POST">

<select name="student_id" required>

<option value="">
Select Student
</option>

<?php
while($row=mysqli_fetch_assoc($students)){
?>

<option value="<?php echo $row['student_id']; ?>">

<?php echo $row['student_id']; ?>
-
<?php echo $row['full_name']; ?>

</option>

<?php } ?>

</select>

<input type="date"
name="attendance_date"
required>

<select name="status" required>

<option value="">
Select Status
</option>

<option value="Present">
Present
</option>

<option value="Absent">
Absent
</option>

</select>

<button name="save">

Save Attendance

</button>

</form>

</div>

<div class="dashboard">

<h2>Attendance Records</h2>

<table>

<tr>

<th>Student ID</th>
<th>Date</th>
<th>Status</th>

</tr>

<?php

$result=mysqli_query($conn,
"SELECT * FROM attendance");

while($data=mysqli_fetch_assoc($result)){

?>

<tr>

<td>
<?php echo $data['student_id']; ?>
</td>

<td>
<?php echo $data['attendance_date']; ?>
</td>

<td>
<?php echo $data['status']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>