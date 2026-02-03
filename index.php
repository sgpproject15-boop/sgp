<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "db.php";
?>

<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Nearby Hostels</title>
<link rel="stylesheet" href="css/style.css">

<style>
body{
    background:linear-gradient(135deg,grey,#ebedee);
}
.container{
    max-width:900px;
    margin:40px auto;
}
h1{
    text-align:center;
    margin-bottom:30px;
}
.card{
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:10px;
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
}
.btn{
    background:#27ae60;
    color:#fff;
    padding:8px 12px;
    border-radius:5px;
    text-decoration:none;
}
.btn:hover{
    background:#1e8449;
}
</style>
</head>

<body>
<div class="container">
<h1>Nearby Hostels</h1>

<?php
$result = mysqli_query($conn,"SELECT * FROM hostels");
while($row = mysqli_fetch_assoc($result)){
?>
<div class="card">
    <h2><?php echo $row['name']; ?></h2>
    <p><b>Type:</b> <?php echo $row['type']; ?></p>
    <p><b>Distance:</b> <?php echo $row['distance']; ?> km</p>
    <p><b>Rent:</b> ₹<?php echo $row['rent']; ?>/month</p>
    <a class="btn" href="hostel_details.php?id=<?php echo $row['id']; ?>">View Details</a>
</div>
<?php } ?>

</div>
</body>
</html>
