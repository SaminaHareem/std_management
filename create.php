<?php
include "conn.php";
if(isset($_POST['save'])){
$name =$_POST['name'];
$email =$_POST['email'];
$query ="INSERT INTO `students`(`name`, `email`) VALUES ('$name','$email')";
$result = mysqli_query($conn,$query);
}
?>
<form method="POST">
    input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="text" name="specialization" placeholder="Specialization" required>
    <input type="number" name="experience" placeholder="Experience">

    <button name="save">Save</butt
    