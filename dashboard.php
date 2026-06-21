<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit();
}
?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>
<a href="create.php">Add students</a>
<a href="read.php">view students</a>
<a href="logout.php">logout</a>