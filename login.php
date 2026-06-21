<?php
session_start();
include "conn.php";
if (isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM `users` WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    if($user){
    if (password_verify($password, $user['password'])){
        $_SESSION['user'] = $user['name'];
        header("Location:dashboard.php");
        exit();
    
    } else{
        echo "Invalid Email or Password";
    }
}
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
<form method="POST">

<h2>Login Application</h2>
    
    Email:<input type="email" name="email" placeholder="Enter your email"><br><br>
    Password<input type="password" name="password" placeholder="Enter your password"><br><br>
    <button name="login">login</button>
</form> 
</body>
</html>

