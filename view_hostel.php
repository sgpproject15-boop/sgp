<?php
session_start();
if(!isset($_SESSION['admin'])) header("location:login.php");
include "../db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>View Hostels</title>
<style>
body{background:#f4f6f9;font-family:Arial;}
table{
    width:90%;
    margin:40px auto;
    border-collapse:collapse;
    background:#fff;
}
th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}
th{background:#243b55;color:white;}
a.btn{
    padding:6px 12px;
    background:#243b55;
    color:white;
    border-radius:4px;
    text-decoration:none;
}
a.delete{background:#c0392b;}
</style>
</head>
<body>

<h2 style="text-align:center">Manage Hostels</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Type</th>
    <th>Rent</th>
    <th>Actions</th>
</tr>

<?php
$res=mysqli_query($conn,"SELECT * FROM hostels");
while($row=mysqli_fetch_assoc($res)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['type']; ?></td>
<td>₹<?php echo $row['rent']; ?></td>
<td>
<a class="btn" href="edit_hostel.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="btn delete" href="delete_hostel.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this hostel?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</body>
</html>
