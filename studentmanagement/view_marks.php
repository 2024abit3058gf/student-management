<?php

session_start();
require 'db.php';


if(!isset($_SESSION['user_id']) || $_SESSION['role']!="lecturer")
{
    header("Location:index.php");
    exit();
}


$sql = "

SELECT 
marks.id,
students.student_name,
students.regno,
courseunit.course_name,
courseunit.courseunit_code,
marks.marks,
marks.grade

FROM marks

INNER JOIN students 
ON students.student_id = marks.student_id

INNER JOIN courseunit
ON courseunit.courseunit_code = marks.courseunit_code

ORDER BY marks.id DESC

";


$result = $conn->query($sql);


?>


<!DOCTYPE html>
<html>

<head>

<title>View Student Marks</title>

<style>

body{

font-family:Segoe UI;
background:#f4f6f9;
padding:30px;

}


.container{

background:white;
padding:30px;
border-radius:12px;
box-shadow:0 0 15px #ccc;

}


h1{

color:#0d6efd;

}


table{

width:100%;
border-collapse:collapse;
margin-top:20px;

}


table th{

background:#0d6efd;
color:white;
padding:12px;

}


table td{

padding:12px;
border-bottom:1px solid #ddd;

text-align:center;

}


.btn{

padding:8px 15px;
border-radius:6px;
text-decoration:none;
color:white;

}


.edit{

background:green;

}


.delete{

background:red;

}


.back{

display:inline-block;
margin-top:20px;
background:#0d6efd;
padding:10px 20px;
color:white;
text-decoration:none;
border-radius:8px;

}


</style>

</head>


<body>


<div class="container">


<h1>
Student Marks
</h1>


<table>


<tr>

<th>ID</th>
<th>Student</th>
<th>Reg No</th>
<th>Course Unit</th>
<th>Code</th>
<th>Marks</th>
<th>Grade</th>
<th>Action</th>

</tr>


<?php while($row=$result->fetch_assoc()){ ?>


<tr>


<td>
<?= $row['id'];?>
</td>


<td>
<?= $row['student_name'];?>
</td>


<td>
<?= $row['regno'];?>
</td>


<td>
<?= $row['course_name'];?>
</td>


<td>
<?= $row['courseunit_code'];?>
</td>


<td>
<?= $row['marks'];?>
</td>


<td>
<?= $row['grade'];?>
</td>


<td>


<a class="btn edit"
href="update_marks.php?id=<?=$row['id'];?>">
Edit
</a>


<a class="btn delete"
onclick="return confirm('Delete this mark?')"
href="delete_marks.php?id=<?=$row['id'];?>">
Delete
</a>


</td>


</tr>


<?php } ?>


</table>



<a class="back"
href="lecturer_dashboard.php">

Back Dashboard

</a>



</div>


</body>

</html>