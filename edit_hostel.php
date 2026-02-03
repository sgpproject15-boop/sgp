<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:login.php");
include "../db.php";

$id=$_GET['id'];
$data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM hostels WHERE id=$id"));

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE hostels SET
    name='$_POST[name]',
    type='$_POST[type]',
    distance='$_POST[distance]',
    rent='$_POST[rent]',
    facilities='$_POST[facilities]',
    contact='$_POST[contact]',
    address='$_POST[address]'
    WHERE id=$id");

    header("location:view_hostels.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Hostel</title>
<style>
body{background:#eef2f3;}
.container{
    width:400px;margin:40px auto;
    background:#fff;padding:20px;border-radius:8px;
}
input,textarea,select{
    width:100%;padding:8px;margin:8px 0;
}
button{
    background:#243b55;color:white;padding:10px;border:none;width:100%;
}
</style>
</head>
<body>

<div class="container">
<h2>Edit Hostel</h2>
<form method="post">
<input name="name" value="<?php echo $data['name']; ?>">
<select name="type">
<option <?php if($data['type']=="Boys") echo "selected"; ?>>Boys</option>
<option <?php if($data['type']=="Girls") echo "selected"; ?>>Girls</option>
</select>
<input name="distance" value="<?php echo $data['distance']; ?>">
<input name="rent" value="<?php echo $data['rent']; ?>">
<textarea name="facilities"><?php echo $data['facilities']; ?></textarea>
<input name="contact" value="<?php echo $data['contact']; ?>">
<textarea name="address"><?php echo $data['address']; ?></textarea>
<button name="update">Update</button>
</form>
</div>

</body>
</html>
