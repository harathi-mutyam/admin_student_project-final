<?php
session_start();
include("../config/db.php");

$student_id=$_SESSION['student_id'];

$query=mysqli_query($conn,
"SELECT * FROM marks
WHERE student_id='$student_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Marks</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="dashboard">

<h2>My Marks</h2>

<table>

<tr>
<th>Subject</th>
<th>Marks</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($query)){
?>

<tr>
<td><?php echo $row['subject_name']; ?></td>
<td><?php echo $row['marks']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
