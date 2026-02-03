<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:login.php");
include "../db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Booking Requests</title>
<style>
table{width:90%;margin:30px auto;border-collapse:collapse;}
th,td{border:1px solid #ccc;padding:10px;text-align:center;}
th{background:#243b55;color:white;}
</style>
</head>
<body>

<h2 style="text-align:center">Booking Requests</h2>

<table>
<tr>
<th>ID</th>
<th>Hostel ID</th>
<th>Name</th>
<th>Phone</th>
<th>Visit Date</th>
<th>Status</th>
</tr>

<?php
$res=mysqli_query($conn,"SELECT * FROM bookings");
while($row=mysqli_fetch_assoc($res)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['hostel_id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['visit_date']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
