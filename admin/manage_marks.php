<?php
session_start();

include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

if(isset($_POST['save'])){

    $student_id = $_POST['student_id'];
    $subject_name = $_POST['subject_name'];
    $marks = $_POST['marks'];

    mysqli_query($conn,
    "INSERT INTO marks(student_id,subject_name,marks)
    VALUES('$student_id','$subject_name','$marks')");

    echo "<script>alert('Marks Added Successfully')</script>";
}

$students = mysqli_query($conn,"SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Marks</title>

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="navbar">
    Manage Student Marks
</div>

<div class="container">

<h2>Add Student Marks</h2>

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

<input type="text"
name="subject_name"
placeholder="Enter Subject Name"
required>

<input type="number"
name="marks"
placeholder="Enter Marks"
required>

<button name="save">

Save Marks

</button>

</form>

</div>

<div class="dashboard">

<h2>All Student Marks</h2>

<table>

<tr>

<th>Student ID</th>
<th>Subject</th>
<th>Marks</th>

</tr>

<?php

$result=mysqli_query($conn,
"SELECT * FROM marks");

while($data=mysqli_fetch_assoc($result)){

?>

<tr>

<td>
<?php echo $data['student_id']; ?>
</td>

<td>
<?php echo $data['subject_name']; ?>
</td>

<td>
<?php echo $data['marks']; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>