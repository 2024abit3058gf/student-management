<?php

session_start();
require 'db.php';


/* ==========================
   CHECK LOGIN
========================== */


if(!isset($_SESSION['user_id']))
{
    header("Location:index.php");
    exit();
}


if($_SESSION['role'] != "student")
{
    header("Location:index.php");
    exit();
}



$user_id=$_SESSION['user_id'];



/* ==========================
   GET STUDENT DETAILS
========================== */


$stmt=$conn->prepare("

SELECT *

FROM students

WHERE user_id=?

");


$stmt->bind_param(
    "i",
    $user_id
);


$stmt->execute();


$student=$stmt->get_result()->fetch_assoc();



if(!$student)
{
    die("Student profile not found.");
}



$student_id=$student['student_id'];



?>



<!DOCTYPE html>

<html>

<head>

<title>Student Dashboard</title>


<style>


body{

font-family:Arial;
background:#f4f4f4;
margin:0;

}



.header{

background:#007bff;
color:white;
padding:20px;
text-align:center;

}



.logout{

float:right;
background:red;
color:white;
padding:10px;
text-decoration:none;
border-radius:5px;

}



.container{

width:90%;
margin:auto;

}



.card{

background:white;
margin-top:25px;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px lightgray;

}



h2{

color:#007bff;

}



table{

width:100%;
border-collapse:collapse;

}



th{

background:#007bff;
color:white;

}



td,th{

padding:12px;
border:1px solid #ddd;
text-align:center;

}



.pass{

color:green;
font-weight:bold;

}



.fail{

color:red;
font-weight:bold;

}



.info{

line-height:2;

}



</style>


</head>



<body>




<div class="header">


<h1>

Student Dashboard


<a href="logout.php" class="logout">

Logout

</a>


</h1>


</div>





<div class="container">





<!-- STUDENT INFORMATION -->


<div class="card">


<h2>Student Information</h2>


<div class="info">


<p>
<b>Name:</b>

<?php echo $student['student_name']; ?>

</p>



<p>

<b>Registration Number:</b>

<?php echo $student['regno']; ?>

</p>



<p>

<b>Course:</b>

<?php echo $student['course']; ?>

</p>



<p>

<b>Email:</b>

<?php echo $student['email']; ?>

</p>



<p>

<b>Contact:</b>

<?php echo $student['contact']; ?>

</p>



</div>


</div>








<!-- RESULTS -->


<div class="card">


<h2>Academic Results</h2>



<table>


<tr>

<th>Course Unit</th>

<th>Course Code</th>

<th>Marks</th>

<th>Grade</th>

<th>Status</th>

</tr>




<?php



$sql="


SELECT


courseunit.course_name,

courseunit.courseunit_code,

marks.marks,

marks.grade



FROM marks



INNER JOIN courseunit


ON courseunit.courseunit_code =
marks.courseunit_code



WHERE marks.student_id=?


";




$stmt=$conn->prepare($sql);



$stmt->bind_param(

"i",

$student_id

);



$stmt->execute();



$result=$stmt->get_result();



$total=0;

$count=0;



while($row=$result->fetch_assoc())

{


$total += $row['marks'];

$count++;


?>


<tr>


<td>

<?php echo $row['course_name']; ?>

</td>



<td>

<?php echo $row['courseunit_code']; ?>

</td>



<td>

<?php echo $row['marks']; ?>

</td>



<td>

<?php echo $row['grade']; ?>

</td>



<td>


<?php


if($row['marks']>=50)

{

echo "<span class='pass'>PASS</span>";

}

else

{

echo "<span class='fail'>FAIL</span>";

}


?>


</td>



</tr>



<?php

}



if($count==0)

{

echo "

<tr>

<td colspan='5'>

No results available yet.

</td>

</tr>

";

}



?>



</table>



</div>








<!-- PERFORMANCE SUMMARY -->


<div class="card">


<h2>Performance Summary</h2>



<?php


if($count>0)

{


$average=$total/$count;



?>


<p>

<b>Total Course Units:</b>

<?php echo $count; ?>

</p>



<p>

<b>Total Marks:</b>

<?php echo $total; ?>

</p>



<p>

<b>Average:</b>

<?php echo number_format($average,2); ?> %

</p>



<p>


<b>Overall Performance:</b>


<?php


if($average>=50)

{

echo "<span class='pass'>PASS</span>";

}

else

{

echo "<span class='fail'>FAIL</span>";

}


?>


</p>



<?php


}

else

{

echo "<p>No academic performance available.</p>";

}


?>



</div>





</div>



</body>

</html>