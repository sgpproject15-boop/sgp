<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:login.php");
include "../db.php";

$id=$_GET['id'];
mysqli_query($conn,"DELETE FROM hostels WHERE id=$id");

header("location:view_hostels.php");
?>
