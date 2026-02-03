<?php 
session_start();
if(!isset($_SESSION['admin'])) header("location:login.php");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../css/style.css">

<style>
/* Background */
body{
    background: linear-gradient(135deg,#141e30,#243b55);
}

/* Container */
.container{
    max-width:500px;
    margin:120px auto;
    background:#ffffff;
    padding:40px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

/* Heading */
h1{
    margin-bottom:30px;
    color:#2c3e50;
}

/* Buttons */
.btn{
    display:block;
    width:100%;
    margin:15px 0;
    padding:12px;
    font-size:16px;
    background:#243b55;
    color:#ffffff;
    border-radius:6px;
    text-decoration:none;
    transition:0.3s;
}

.btn:hover{
    background:#141e30;
}
</style>

</head>
<body>

<div class="container">
    <h1>Admin Dashboard</h1>
    <a class="btn" href="add_hostel.php">Add Hostel</a>
    <a class="btn" href="view_hostel.php">Manage Hostels</a>
    <a class="btn" href="view_bookings.php">View Bookings</a>
    <a class="btn" href="logout.php">Logout</a>
</div>

</body>
</html>
