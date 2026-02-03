<?php
include "db.php";

$id = $_GET['id'];

// insert review
if(isset($_POST['submit_review'])){
    mysqli_query($conn,"INSERT INTO reviews(hostel_id,rating,review)
    VALUES('$id','$_POST[rating]','$_POST[review]')");
}

// fetch hostel
$data = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM hostels WHERE id=$id")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Hostel Details</title>

<style>
body{
    background:#f2f6fc;
    font-family:Arial;
}
.container{
    max-width:700px;
    margin:50px auto;
}
.card{
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}
img{
    width:100%;
    border-radius:8px;
    margin-bottom:20px;
}
.btn{
    display:inline-block;
    margin-top:15px;
    background:#3498db;
    color:#fff;
    padding:10px 15px;
    border-radius:6px;
    text-decoration:none;
}
.btn:hover{
    background:#1f6fa8;
}
textarea,select,input{
    width:100%;
    padding:8px;
    margin:8px 0;
}
button{
    padding:10px 15px;
    background:#27ae60;
    border:none;
    color:white;
    border-radius:5px;
}
</style>
</head>

<body>

<div class="container">
<div class="card">

<img src="images/<?php echo $data['image']; ?>">
<h2><?php echo $data['name']; ?></h2>

<p><b>Type:</b> <?php echo $data['type']; ?></p>
<p><b>Distance:</b> <?php echo $data['distance']; ?> km</p>
<p><b>Rent:</b> ₹<?php echo $data['rent']; ?></p>
<p><b>Facilities:</b> <?php echo $data['facilities']; ?></p>
<p><b>Contact:</b> <?php echo $data['contact']; ?></p>
<p><b>Address:</b> <?php echo $data['address']; ?></p>

<a class="btn" href="<?php echo $data['map_link']; ?>" target="_blank">View on Map</a>

<hr>

<h3>Ratings & Reviews</h3>

<form method="post">
    <select name="rating" required>
        <option value="">Select Rating</option>
        <option>5</option>
        <option>4</option>
        <option>3</option>
        <option>2</option>
        <option>1</option>
    </select>

    <textarea name="review" placeholder="Write your review" required></textarea>

    <button name="submit_review">Submit Review</button>
</form>

<hr>

<?php
$rev = mysqli_query($conn,"SELECT * FROM reviews WHERE hostel_id=$id");
while($r = mysqli_fetch_assoc($rev)){
    echo "<p>⭐ ".$r['rating']."/5<br>".$r['review']."</p><hr>";
}
?>

</div>
</div>

</body>
</html>
