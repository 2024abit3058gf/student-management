<?php
session_start();
require 'db.php';
$msg ="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username  = $_POST['username'];
    $password  = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, password,role  FROM users WHERE username = ?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();
    if($row = $result->fetch_assoc()){
        if(password_verify($password, $row['password'])){
   $_SESSION['user_id']= $row['id'];
         $_SESSION['role']= $row['role'];
         //redirect users based on their role
         if($row['role']== 'student'){
            header("Location: student_dashboard.php");
         }else{
             header("Location: lecturer_dashboard.php");

         }
         exit();
        }else{
            $msg = "<p> Invalid password</p>";
        }
     
    }else{
        $msg = "<p> username not found</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        input, button { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        
         <?= $msg ?>
        
        
    
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p style="text-align:center; font-size:12px;">Need an account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>