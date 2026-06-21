<?php
include "conn.php";
$id =$_GET['id'];
$query ="DELETE FROM `students` WHERE '$id";
header("Location:read.php");
?>