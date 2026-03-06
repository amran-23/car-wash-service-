<?php
include("connection.php");

if(isset($_POST['save'])){

$name=$_POST['name'];
$desc=$_POST['desc'];
$price=$_POST['price'];

$conn->query("INSERT INTO Package(PackageName,PackageDescription,PackagePrice)
VALUES('$name','$desc','$price')");
$conn->query("INSERT INTO activities(activity)
VALUES('New package added: $name')");
}

$result=$conn->query("SELECT * FROM Package");
?>

<link rel="stylesheet" href="style.css">

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Packages</h2>

<form method="POST">

<input name="name" placeholder="Package Name">

<input name="desc" placeholder="Description">

<input name="price" placeholder="Price">

<button name="save">Add Package</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Description</th>
<th>Price</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?=$row['PackageNumber']?></td>

<td><?=$row['PackageName']?></td>

<td><?=$row['PackageDescription']?></td>

<td><?=$row['PackagePrice']?></td>

</tr>

<?php } ?>

</table>

<a href="dashboard.php">
<button class="backbtn">Back</button>
</a>

</div>