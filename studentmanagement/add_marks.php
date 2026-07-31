<?php

session_start();

require 'db.php';



/*
----------------------------------
CHECK LOGIN
----------------------------------
*/

if(!isset($_SESSION['user_id']) || $_SESSION['role']!="lecturer")
{
    header("Location:index.php");
    exit();
}



$message="";



/*
----------------------------------
FETCH STUDENTS
----------------------------------
*/

$students = $conn->query("

SELECT student_id, student_name, regno

FROM students

ORDER BY student_name ASC

");



/*
----------------------------------
FETCH COURSE UNITS
----------------------------------
*/

$courses = $conn->query("

SELECT courseunit_id, course_name, courseunit_code

FROM courseunit

ORDER BY course_name ASC

");





/*
----------------------------------
ADD MARKS
----------------------------------
*/


if(isset($_POST['save']))
{


$student_id = $_POST['student_id'];

$course_code = $_POST['courseunit_code'];

$marks = $_POST['marks'];





/*
CALCULATE GRADE
*/


if($marks >= 80)
{
    $grade="A";
}

elseif($marks >=70)
{
    $grade="B";
}

elseif($marks >=60)
{
    $grade="C";
}

elseif($marks >=50)
{
    $grade="D";
}

else
{
    $grade="F";
}





/*
GET STUDENT REGISTRATION NUMBER
*/


$getStudent=$conn->prepare("

SELECT regno

FROM students

WHERE student_id=?

");


$getStudent->bind_param("i",$student_id);

$getStudent->execute();


$result=$getStudent->get_result();


$student=$result->fetch_assoc();


$regno=$student['regno'];






/*
CHECK DUPLICATE MARKS
*/


$check=$conn->prepare("

SELECT id

FROM marks

WHERE student_id=?

AND courseunit_code=?

");


$check->bind_param(
"is",
$student_id,
$course_code
);


$check->execute();


$exists=$check->get_result();



if($exists->num_rows>0)
{

$message="Marks already exist for this student in this course unit.";

}

else
{


$stmt=$conn->prepare("


INSERT INTO marks
(
regno,
student_id,
courseunit_code,
marks,
grade

)

VALUES
(?,?,?,?,?)


");



$stmt->bind_param(

"sisds",

$regno,
$student_id,
$course_code,
$marks,
$grade

);



if($stmt->execute())
{

$message="Student marks added successfully.";

}

else
{

$message="Failed to save marks.";

}



}



}



?>



<!DOCTYPE html>

<html>

<head>


<title>Add Student Marks</title>


<style>


body{

font-family:Segoe UI,sans-serif;

background:#f4f6f9;

padding:40px;

}



.container{


width:500px;

background:white;

padding:35px;

margin:auto;

border-radius:12px;

box-shadow:0 0 15px #ccc;


}



h1{

text-align:center;

color:#0d6efd;

}



label{

font-weight:bold;

}



select,input{


width:100%;

padding:12px;

margin:10px 0 20px;

border:1px solid #ccc;

border-radius:7px;


}



button{


width:100%;

background:#0d6efd;

color:white;

padding:13px;

border:0;

border-radius:8px;

font-size:17px;

cursor:pointer;


}



button:hover{

background:#084298;

}



.message{


background:#e9f7ef;

padding:15px;

margin-bottom:20px;

border-radius:8px;

text-align:center;


}



.back{


display:block;

margin-top:20px;

text-align:center;

text-decoration:none;

background:#333;

color:white;

padding:12px;

border-radius:8px;


}



</style>



</head>



<body>



<div class="container">



<h1>
Add Student Marks
</h1>



<?php

if($message!="")
{

echo "

<div class='message'>

$message

</div>

";

}

?>




<form method="POST">



<label>
Select Student
</label>



<select name="student_id" required>


<option value="">
-- Select Student --
</option>


<?php while($row=$students->fetch_assoc()){ ?>


<option value="<?=$row['student_id'];?>">

<?=$row['student_name'];?> 
(<?=$row['regno'];?>)

</option>


<?php } ?>


</select>





<label>
Select Course Unit
</label>



<select name="courseunit_code" required>


<option value="">
-- Select Course Unit --
</option>



<?php while($row=$courses->fetch_assoc()){ ?>


<option value="<?=$row['courseunit_code'];?>">


<?=$row['course_name'];?>

(<?=$row['courseunit_code'];?>)


</option>



<?php } ?>


</select>





<label>
Enter Marks
</label>


<input type="number"
name="marks"
min="0"
max="100"
step="0.1"
required>




<button name="save">

Save Marks

</button>



</form>




<a href="lecturer_dashboard.php"
class="back">

Back To Dashboard

</a>



</div>



</body>


</html>