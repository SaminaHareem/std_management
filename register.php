<?php
include "conn.php";
if (isset($_POST['register'])){
   $name= $_POST['name'];
   $email =$_POST['email'];
    $password =$_POST['password'];
    $password = password_hash($password,PASSWORD_DEFAULT);
    $query ="INSERT INTO `users`( `name`, `email`, `password`) VALUES ('$name','$email','$password')";
    $result = mysqli_query($conn,$query);
        echo "registered successfully";

    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="register.css">
    
</head>
<body>
   
    <form method="POST">
 <h2>Registration form</h2>
 
Name:<input type="text" name="name" placeholder="Enter your name"><br><br>
Email:<input type="email" name="email" placeholder="Enter your email"><br><br>
Password<input type="password" name="password" placeholder="Enter your password"><br><br>
Confirm: <input type="password" name="confirm"><br>
<button name="register">Signup</button>
</form>
</body>
</html>