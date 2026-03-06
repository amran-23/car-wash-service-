<?php
include("connection.php");

if(isset($_POST['save'])){

$plate=$_POST['plate'];
$package=$_POST['package'];
$date=$_POST['date'];

$conn->query("INSERT INTO ServicePackage(PlateNumber,PackageNumber,ServiceDate)
VALUES('$plate','$package','$date')");
}

$cars=$conn->query("SELECT * FROM Car");
$packages=$conn->query("SELECT * FROM Package");
?>

<link rel="stylesheet" href="style.css">

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Service Record</h2>

<form method="POST">

<select name="plate">

<option>Select Car</option>

<?php while($c=$cars->fetch_assoc()){ ?>

<option value="<?=$c['PlateNumber']?>">

<?=$c['PlateNumber']?>

</option>

<?php } ?>

</select>

<select name="package">

<option>Select Package</option>

<?php while($p=$packages->fetch_assoc()){ ?>

<option value="<?=$p['PackageNumber']?>">

<?=$p['PackageName']?>

</option>

<?php } ?>

</select>

<input type="date" name="date">

<button name="save">Save</button>

</form>

<a href="dashboard.php">
<button class="backbtn">Back</button>
</a>

</div>
<?php

$result=$conn->query("
SELECT ServicePackage.RecordNumber,Car.PlateNumber,Package.PackageName,ServicePackage.ServiceDate
FROM ServicePackage
JOIN Car ON ServicePackage.PlateNumber=Car.PlateNumber
JOIN Package ON ServicePackage.PackageNumber=Package.PackageNumber
");
?>
<link rel="stylesheet" href="style.css">

<h3>Service Records</h3>

<table>

<tr>
<th>Record No</th>
<th>Plate Number</th>
<th>Package</th>
<th>Service Date</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?=$row['RecordNumber']?></td>
<td><?=$row['PlateNumber']?></td>
<td><?=$row['PackageName']?></td>
<td><?=$row['ServiceDate']?></td>

</tr>

<?php } ?>

</table>