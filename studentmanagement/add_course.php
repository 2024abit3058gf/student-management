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


$message = "";


/*
----------------------------------
ADD COURSE UNIT
----------------------------------
*/

if(isset($_POST['add_course']))
{

    $course_name = trim($_POST['course_name']);

    $courseunit_code = trim($_POST['courseunit_code']);

    $credit_units = $_POST['credit_units'];



    //check duplicate course code

    $check = $conn->prepare("
    SELECT *
    FROM courseunit
    WHERE courseunit_code=?
    ");

    $check->bind_param(
        "s",
        $courseunit_code
    );

    $check->execute();

    $result = $check->get_result();



    if($result->num_rows > 0)
    {

        $message = "Course Unit already exists.";

    }

    else
    {

        $stmt = $conn->prepare("

        INSERT INTO courseunit

        (
        course_name,
        courseunit_code,
        credit_units
        )

        VALUES(?,?,?)

        ");


        $stmt->bind_param(

        "ssi",

        $course_name,
        $courseunit_code,
        $credit_units

        );


        if($stmt->execute())
        {

            $message = "Course Unit added successfully.";

        }

        else
        {

            $message = "Failed to add Course Unit.";

        }


    }


}

?>



<!DOCTYPE html>
<html>

<head>

<title>Add Course Unit</title>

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



/*=====================
       SIDEBAR
======================*/


.sidebar{

position:fixed;
top:0;
left:0;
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
border-radius:8px;
font-size:17px;
transition:.3s;

}


.sidebar ul li a:hover{

background:white;
color:#0d6efd;

}


.sidebar i{

margin-right:10px;

}




/*=====================
    MAIN CONTENT
======================*/


.main-content{

margin-left:280px;
padding:30px;

}



.header{

background:white;
padding:25px;
border-radius:12px;
box-shadow:0 0 15px rgba(0,0,0,.1);

display:flex;
justify-content:space-between;
align-items:center;

}


.header h1{

color:#0d6efd;

}


.logout{

text-decoration:none;
background:red;
color:white;
padding:12px 25px;
border-radius:8px;

}


.logout:hover{

background:#c82333;

}




/*=====================
        FORM
======================*/


.card{

background:white;
margin-top:30px;
padding:40px;
border-radius:12px;
box-shadow:0 0 15px rgba(0,0,0,.1);

}


.card h2{

color:#0d6efd;
margin-bottom:25px;

}


label{

display:block;
font-weight:bold;
margin-bottom:10px;

}


input{

width:100%;
padding:15px;
margin-bottom:20px;
border:1px solid #cccccc;
border-radius:8px;
font-size:16px;

}


button{

background:#0d6efd;
color:white;
border:none;
padding:15px 30px;
border-radius:8px;
cursor:pointer;
font-size:17px;

}


button:hover{

background:#084298;

}



.message{

margin-top:20px;
padding:20px;
background:#d4edda;
color:#155724;
border-radius:8px;
font-weight:bold;

}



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



<!--=====================
        SIDEBAR
======================-->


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





<!--=====================
      MAIN CONTENT
======================-->


<div class="main-content">


<div class="header">


<h1>

Add Course Unit

</h1>



<a href="logout.php"
class="logout">

Logout

</a>


</div>




<?php

if(!empty($message))
{

?>

<div class="message">

<?php echo $message; ?>

</div>

<?php

}

?>





<div class="card">


<h2>

Course Unit Details

</h2>



<form method="POST">


<label>

Course Name

</label>


<input type="text"

name="course_name"

placeholder="Enter Course Name"

required>



<label>

Course Unit Code

</label>


<input type="text"

name="courseunit_code"

placeholder="Enter Course Unit Code"

required>



<label>

Credit Units

</label>


<input type="number"

name="credit_units"

placeholder="Enter Credit Units"

required>



<button
type="submit"
name="add_course">

Add Course Unit

</button>


</form>



</div>



</div>




<script>


/*
-----------------------
FORM ANIMATION
-----------------------
*/

const inputs = document.querySelectorAll("input");


inputs.forEach((input)=>{


input.addEventListener("focus",()=>{

input.style.boxShadow =
"0 0 10px rgba(13,110,253,.3)";


});


input.addEventListener("blur",()=>{

input.style.boxShadow="none";


});


});


</script>



</body>
</html>
```
