<?php
session_start();
include "../db.php";
if(isset($_POST['login'])){
    $u=$_POST['username'];
    $p=$_POST['password'];
    $q=mysqli_query($conn,"SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q)>0){
        $_SESSION['admin']=$u;
        header("location:dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../css/style.css">

<style>
/* Page background */
body{
    background: linear-gradient(135deg,grey,grey);
}

/* Center box */
.container{
    max-width:400px;
    margin:120px auto;
    background:black;
    padding:30px;
    border-radius:10px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

/* Heading */
h2{
    text-align:center;
    margin-bottom:25px;
    color:grey;
}

/* Inputs */
input[type="text"],
input[type="password"]{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:15px;
}

/* Button */
.btn{
    width:100%;
    background:green;
    padding:12px;
    font-size:16px;
    border-radius:6px;
}

.btn:hover{
    background:#182848;
}
</style> 

</head>
<body>

<div class="container">
    <h2>Admin Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="login" value="Login" class="btn">
    </form>
</div>

</body>
</html>
