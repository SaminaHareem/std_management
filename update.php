 
 <!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="update.css">
</head>
<body>
    <?php
include "conn.php";

// 1️⃣ ID ko safely lein
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Agar ID empty ho, user ko read.php par bhej do
if(empty($id)){
    header("Location: read.php");
    exit();
}

// 2️⃣ Student data fetch karein
$query = "SELECT * FROM students WHERE id ='$id'";
$result = mysqli_query($conn, $query);

// Check karein ke student exist karta hai ya nahi
if(!$result || mysqli_num_rows($result) == 0){
    // Student nahi mila, read.php par bhej do
    header("Location: read.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

// 3️⃣ Update logic
if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $query_update = "UPDATE students SET name='$name', email='$email' WHERE id ='$id'";
    if(mysqli_query($conn, $query_update)){
        header("Location: read.php"); // Success ke baad read page par redirect
        exit();
    } else {
        echo "Update failed: " . mysqli_error($conn);
    }
}
?>

<!-- 4️⃣ Form -->
<form method="POST">
    Name: <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>"><br>
    Email: <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"><br>
    <button type="submit" name="update">Update</button>
</form>