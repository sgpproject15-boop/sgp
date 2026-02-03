<?php
session_start();
include "../db.php";
if(isset($_POST['add'])){
    $img=$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'],"../images/".$img);

    mysqli_query($conn,"INSERT INTO hostels VALUES(NULL,
    '$_POST[name]','$_POST[type]','$_POST[distance]',
    '$_POST[rent]','$_POST[facilities]','$_POST[contact]',
    '$_POST[address]','$_POST[map]','$img')");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Hostel</title>
<link rel="stylesheet" href="../css/style.css">

<style>
body{
    background:linear-gradient(135deg,#2193b0,#6dd5ed);
}
.container{
    max-width:600px;
    margin:60px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}
h2{
    text-align:center;
    margin-bottom:20px;
}
input, select, textarea{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
}
.btn{
    width:100%;
    background:#2193b0;
    color:#fff;
    padding:12px;
    font-size:16px;
    border-radius:6px;
}
.btn:hover{
    background:#176c85;
}
</style>
</head>

<body>
<div class="container">
<h2>Add Hostel</h2>
<form method="post" enctype="multipart/form-data">
<input name="name" placeholder="Hostel Name" required>
<select name="type">
<option>Boys</option>
<option>Girls</option>
</select>
<input name="distance" placeholder="Distance (km)" required>
<input name="rent" placeholder="Rent" required>
<textarea name="facilities" placeholder="Facilities"></textarea>
<input name="contact" placeholder="Contact" required>
<textarea name="address" placeholder="Address"></textarea>
<input name="map" placeholder="Google Map Link">
<input type="file" name="image" required>
<input type="submit" name="add" value="Add Hostel" class="btn">
</form>
</div>
</body>
</html>
