<?php

session_start();

require 'db.php';


if(!isset($_SESSION['user_id']) || $_SESSION['role']!="lecturer")
{
    header("Location:index.php");
    exit();
}



$id = $_GET['id'] ?? '';



if(isset($_POST['update']))
{


$marks = $_POST['marks'];



if($marks>=80)
{
$grade="A";
}
elseif($marks>=70)
{
$grade="B";
}
elseif($marks>=60)
{
$grade="C";
}
elseif($marks>=50)
{
$grade="D";
}
else
{
$grade="F";
}



$stmt=$conn->prepare("

UPDATE marks

SET marks=?,
grade=?

WHERE id=?

");


$stmt->bind_param(
"isi",
$marks,
$grade,
$id
);


$stmt->execute();


header("Location:view_marks.php");

exit();


}



$result=$conn->query("

SELECT *

FROM marks

WHERE id='$id'

");


$data=$result->fetch_assoc();


?>



<!DOCTYPE html>

<html>

<head>

<title>Update Marks</title>


<style>

body{

font-family:Segoe UI;
background:#f4f6f9;
padding:40px;

}


.box{

background:white;
width:400px;
padding:30px;
margin:auto;
border-radius:12px;
box-shadow:0 0 15px #ccc;

}


h2{

color:#0d6efd;

}


input{

width:100%;
padding:12px;
margin:15px 0;

}


button{

background:#0d6efd;
color:white;
padding:12px;
border:0;
width:100%;
border-radius:8px;

}


</style>


</head>


<body>



<div class="box">


<h2>
Update Marks
</h2>


<form method="POST">


<label>
Marks
</label>


<input type="number"
name="marks"
value="<?=$data['marks'];?>"
required>


<button name="update">

Update

</button>


</form>


</div>


</body>

</html>