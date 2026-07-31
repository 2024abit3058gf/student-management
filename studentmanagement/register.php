<?php
require 'db.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];
    $name    =  $_POST['name'];
    $email   = $_POST['email'];

    // insert into user table  
    $stmt = $conn-> prepare("INSERT INTO users(username,password,role) VALUES(?,?,?)");
    $stmt-> bind_param("sss",$username, $password,$role);
    if($stmt->execute()){
        $user_id  = $stmt->insert_id;

        if($role == 'student'){
            $regno = $_POST['regno'];
            $course = $_POST['course'];
            $contact = $_POST['contact'];
            $stmt2 =  $conn-> prepare("INSERT INTO students(user_id,student_name,regno,course, email, contact) 
            VALUES(?,?,?,?,?,?)");
            $stmt2-> bind_param("isssss",$user_id,$name, $regno,$course,$email,$contact);
            $stmt2->execute();
        }else{
            $stmt2 = $conn->prepare("INSERT INTO  lecturers(user_id, lecturer_name,email)VALUES(?,?,?)");
            $stmt2-> bind_param("iss",$user_id,$name, $email);
            $stmt2->execute();
        }
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 320px; }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .success { color: green; } .error { color: red; }
    </style>
    <script>
        function toggleFields() {
            var role = document.getElementById("role").value;
            var studentFields = document.getElementById("student_fields");
            if (role === "student") {
                studentFields.style.display = "block";
            } else {
                studentFields.style.display = "none";
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            
            <select name="role" id="role" onchange="toggleFields()" required>
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
            </select>
            
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            
            <!-- Student Specific Fields -->
            <div id="student_fields">
                <input type="text" name="regno" placeholder="Registration Number">
                <select name="course">
                    <option value="BIT">BIT</option>
                    <option value="CS">CS</option>
                    <option value="SE">SE</option>
                </select>
                <input type="text" name="contact" placeholder="Contact Number (e.g., 0712345678)">
            </div>

            <button type="submit">Register</button>
        </form>
        <p style="text-align:center; font-size:12px;">Already have an account? <a href="index.php">Login</a></p>
    </div>
</body>
</html>