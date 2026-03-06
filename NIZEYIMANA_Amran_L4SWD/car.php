<?php
include("connection.php");

if(isset($_POST['save'])){

$plate=$_POST['plate'];
$type=$_POST['type'];
$size=$_POST['size'];
$driver=$_POST['driver'];
$phone=$_POST['phone'];

$conn->query("INSERT INTO Car VALUES('$plate','$type','$size','$driver','$phone')");
$conn->query("INSERT INTO activities(activity)
VALUES('New car added: $plate')");
}
?>

<link rel="stylesheet" href="style.css">

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Add Car</h2>

<form method="POST">

<input name="plate" placeholder="Plate Number">

<input name="type" placeholder="Car Type">

<input name="size" placeholder="Car Size">

<input name="driver" placeholder="Driver Name">

<input name="phone" placeholder="Phone Number">

<button name="save">Save</button>

</form>
<?php
$result = $conn->query("SELECT * FROM Car");
?>

<h3>Registered Cars</h3>

<table>

<tr>
<th>Plate Number</th>
<th>Car Type</th>
<th>Car Size</th>
<th>Driver Name</th>
<th>Phone</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?=$row['PlateNumber']?></td>
<td><?=$row['CarType']?></td>
<td><?=$row['CarSize']?></td>
<td><?=$row['DriverName']?></td>
<td><?=$row['PhoneNumber']?></td>

</tr>

<?php } ?>

</table>



<a href="dashboard.php">
<button class="backbtn">Back</button>
</a>

</div>