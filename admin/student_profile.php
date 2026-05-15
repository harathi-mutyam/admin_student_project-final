<?php
include("../config/db.php");

$id = $_GET['id'];

/* Get student info */
$student = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$stu = mysqli_fetch_assoc($student);

/* Marks */
$marks = mysqli_query($conn, "
    SELECT * FROM marks
    WHERE student_id='{$stu['student_id']}'
");

/* Attendance */
$attendance = mysqli_query($conn, "
    SELECT * FROM attendance
    WHERE student_id='{$stu['student_id']}'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .box{
            width:80%;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
            margin-top:20px;
        }
        table{
            width:100%;
            border-collapse:collapse;
        }
        th{
            background:#0d6efd;
            color:white;
        }
        th,td{
            border:1px solid #ccc;
            padding:10px;
            text-align:center;
        }
        .no-data{
            text-align:center;
            padding:15px;
            background:#fff3cd;
        }
    </style>
</head>

<body>


<div class="navbar">Student Profile


</div>

<div class="box">

<h2>Student Info</h2>

<p><b>Name:</b> <?= $stu['full_name'] ?></p>
<p><b>Email:</b> <?= $stu['email'] ?></p>
<p><b>Course:</b> <?= $stu['course'] ?></p>

<a href="edit_student.php?id=<?= $stu['id'] ?>" style="color:green;">
    Edit Student
</a>
<br>
 <a href="admin_dashboard.php" style="margin-right:20px;">
        ⬅ Dashboard
    </a>

</div>

<!-- MARKS -->
<!-- MARKS -->
<div class="box">

<h2>Marks</h2>

<table>
<tr>
    <th>Subject</th>
    <th>Marks</th>
    <th>Action</th>
</tr>

<?php if(mysqli_num_rows($marks) > 0){ ?>

    <?php while($m = mysqli_fetch_assoc($marks)){ ?>
        <tr>
            <td><?= $m['subject_name'] ?></td>
            <td><?= $m['marks'] ?></td>
            <td>
                <a href="edit_marks.php?id=<?= $m['id'] ?>" style="color:green;">
                    Edit
                </a>
                |
                <a href="delete_marks.php?id=<?= $m['id'] ?>&student_id=<?= $stu['id'] ?>"
                   onclick="return confirm('Delete this mark?')"
                   style="color:red;">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>

<?php } else { ?>

<tr>
    <td colspan="3" class="no-data">No marks available</td>
</tr>

<?php } ?>

</table>

</div>




<!-- Attendence -->


<!-- ATTENDANCE -->
<div class="box">

<h2>Attendance</h2>

<table>

<tr>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if(mysqli_num_rows($attendance) > 0){ ?>

    <?php while($a = mysqli_fetch_assoc($attendance)){ ?>

        <tr>

            <td><?= $a['attendance_date'] ?></td>

            <td><?= $a['status'] ?></td>

            <td>

                <a href="edit_attendance.php?id=<?= $a['id'] ?>"
                   style="color:green;">
                    Edit
                </a>

                |

                <a href="delete_attendance.php?id=<?= $a['id'] ?>&student_id=<?= $stu['id'] ?>"
                   onclick="return confirm('Delete attendance?')"
                   style="color:red;">
                    Delete
                </a>

            </td>

        </tr>

    <?php } ?>

<?php } else { ?>

<tr>
    <td colspan="3" class="no-data">
        No attendance available
    </td>
</tr>

<?php } ?>

</table>

</div>
</body>
</html>
