<?php
include("../config/db.php");

if(isset($_POST['save'])){

    $student_id=$_POST['student_id'];
    $full_name=$_POST['full_name'];
    $course=$_POST['course'];

    mysqli_query($conn,
    "INSERT INTO students(student_id,full_name,course)
    VALUES('$student_id','$full_name','$course')");

    echo "Student Added";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="container">

<h2>Add Student</h2>

<form method="POST">

<input type="text"
name="student_id"
placeholder="Student ID"
required>

<input type="text"
name="full_name"
placeholder="Full Name"
required>

<input type="text"
name="course"
placeholder="Course"
required>

<button name="save">Save Student</button>

</form>

</div>

</body>
</html>