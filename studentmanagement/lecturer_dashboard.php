```php
<?php

session_start();
require 'db.php';


/*
----------------------------------
CHECK LOGIN
----------------------------------
*/

if(!isset($_SESSION['user_id']))
{
    header("Location:index.php");
    exit();
}


if($_SESSION['role'] != "lecturer")
{
    header("Location:index.php");
    exit();
}



/*
----------------------------------
TOTAL STUDENTS
----------------------------------
*/

$students = $conn->query("
SELECT COUNT(*) AS total
FROM students
");

$totalStudents = $students->fetch_assoc();



/*
----------------------------------
TOTAL COURSE UNITS
----------------------------------
*/

$courses = $conn->query("
SELECT COUNT(*) AS total
FROM courseunit
");

$totalCourses = $courses->fetch_assoc();


?>



<!DOCTYPE html>
<html>

<head>

<title>Lecturer Dashboard</title>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">



<style>


*{
margin:0;
padding:0;
box-sizing:border-box;
}


body{

font-family:Segoe UI,sans-serif;
background:#f4f6f9;

}



/*=========================
        SIDEBAR
==========================*/


.sidebar{

position:fixed;
left:0;
top:0;
width:260px;
height:100vh;
background:#0d6efd;
padding:30px;

}


.sidebar h2{

color:white;
text-align:center;
margin-bottom:40px;

}


.sidebar ul{

list-style:none;

}


.sidebar ul li{

margin-bottom:15px;

}


.sidebar ul li a{

display:block;
padding:15px;
text-decoration:none;
color:white;
font-size:17px;
border-radius:8px;
transition:.3s;

}


.sidebar ul li a:hover{

background:white;
color:#0d6efd;

}


.sidebar i{

margin-right:10px;

}



/*=========================
      MAIN CONTENT
==========================*/


.main-content{

margin-left:280px;
padding:30px;

}



/*=========================
        HEADER
==========================*/


.header{

background:white;
padding:25px;
border-radius:12px;
box-shadow:0 0 10px rgba(0,0,0,.1);

display:flex;
justify-content:space-between;
align-items:center;

}


.header h1{

color:#0d6efd;

}



.logout{

background:red;
color:white;
text-decoration:none;
padding:12px 25px;
border-radius:8px;

}


.logout:hover{

background:#c82333;

}




/*=========================
       DASHBOARD CARDS
==========================*/


.cards{


display:grid;

grid-template-columns:
repeat(auto-fit,minmax(250px,1fr));

gap:25px;

margin-top:30px;

}



.card{

background:white;
padding:30px;
border-radius:12px;
box-shadow:0 0 15px rgba(0,0,0,.1);

text-align:center;
transition:.3s;

cursor:pointer;

}


.card:hover{

transform:translateY(-8px);

}


.card i{

font-size:45px;
color:#0d6efd;
margin-bottom:15px;

}


.card h2{

color:#0d6efd;
margin-bottom:15px;

}


.card p{

font-size:35px;
font-weight:bold;

}




/*=========================
       QUICK ACCESS
==========================*/


.quick-links{


margin-top:40px;

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(250px,1fr));

gap:25px;


}


.link-card{


background:white;

padding:30px;

border-radius:12px;

text-align:center;

box-shadow:0 0 15px rgba(0,0,0,.1);

transition:.3s;


}


.link-card:hover{


transform:translateY(-10px);

background:#0d6efd;

}


.link-card:hover a{

color:white;

}


.link-card i{

font-size:40px;

margin-bottom:15px;

color:#0d6efd;

}


.link-card:hover i{

color:white;

}


.link-card a{


text-decoration:none;

font-size:20px;

font-weight:bold;

color:black;


}




/*=========================
      RESPONSIVENESS
==========================*/


@media(max-width:768px){


.sidebar{

position:relative;
width:100%;
height:auto;

}


.main-content{

margin-left:0;

}


.header{

flex-direction:column;
gap:20px;

}


}


</style>

</head>



<body>



<!--==========================
        SIDEBAR
===========================-->


<div class="sidebar">


<h2>Lecturer Panel</h2>


<ul>


<li>

<a href="lecturer_dashboard.php">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

</li>



<li>

<a href="add_course.php">

<i class="fa-solid fa-book"></i>

Add Course Unit

</a>

</li>



<li>

<a href="add_marks.php">

<i class="fa-solid fa-pen"></i>

Add Student Marks

</a>

</li>



<li>

<a href="view_marks.php">

<i class="fa-solid fa-table"></i>

View Student Marks

</a>

</li>



<li>

<a href="update_marks.php">

<i class="fa-solid fa-rotate"></i>

Update Marks

</a>

</li>




<li>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</li>



</ul>


</div>





<!--==========================
       MAIN CONTENT
===========================-->


<div class="main-content">


<div class="header">


<h1>

Welcome Lecturer

</h1>



<a href="logout.php"
class="logout">

Logout

</a>


</div>




<!--==========================
      TOTALS SECTION
===========================-->


<div class="cards">


<div class="card">

<i class="fa-solid fa-user-graduate"></i>

<h2>Total Students</h2>

<p>

<?php echo $totalStudents['total'];?>

</p>


</div>




<div class="card">


<i class="fa-solid fa-book-open"></i>

<h2>Total Course Units</h2>

<p>

<?php echo $totalCourses['total'];?>

</p>


</div>



</div>




<!--==========================
       QUICK ACCESS
===========================-->


<h1 style="margin-top:50px;">

Quick Access

</h1>


<div class="quick-links">



<div class="link-card">

<i class="fa-solid fa-book"></i>

<br>

<a href="add_course.php">

Add Course Unit

</a>

</div>




<div class="link-card">

<i class="fa-solid fa-pen"></i>

<br>

<a href="add_marks.php">

Add Student Marks

</a>

</div>




<div class="link-card">

<i class="fa-solid fa-table"></i>

<br>

<a href="view_marks.php">

View Student Marks

</a>

</div>




<div class="link-card">

<i class="fa-solid fa-rotate"></i>

<br>

<a href="update_marks.php">

Update Marks

</a>

</div>




<div class="link-card">

<i class="fa-solid fa-right-from-bracket"></i>

<br>

<a href="logout.php">

Logout

</a>

</div>



</div>



</div>




<script>


/*
-----------------------------
DASHBOARD ANIMATION
-----------------------------
*/


const cards = document.querySelectorAll(".card");


cards.forEach((card)=>{

card.addEventListener("mouseover",()=>{

card.style.transition=".3s";

});


});




const links = document.querySelectorAll(".link-card");


links.forEach((item)=>{


item.addEventListener("click",()=>{


item.style.transform="scale(0.98)";


setTimeout(()=>{

item.style.transform="scale(1)";

},150);


});


});


</script>



</body>
</html>
```
