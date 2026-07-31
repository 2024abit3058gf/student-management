<?php

session_start();

require 'db.php';


if(!isset($_SESSION['user_id']) || $_SESSION['role']!="lecturer")
{
    header("Location:index.php");
    exit();
}



if(isset($_GET['id']))
{

$id=$_GET['id'];



$stmt=$conn->prepare("

DELETE FROM marks

WHERE id=?

");


$stmt->bind_param("i",$id);


$stmt->execute();


}


header("Location:view_marks.php");

exit();


?>