<?php
include("connection.php");
?>

<link rel="stylesheet" href="style.css">

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Daily Car Washing Report</h2>

<table>

<tr>
<th>Plate Number</th>
<th>Package Name</th>
<th>Description</th>
<th>Amount Paid</th>
<th>Payment Date</th>
</tr>

<?php

$query = "
SELECT 
Car.PlateNumber,
Package.PackageName,
Package.PackageDescription,
Payment.AmountPaid,
Payment.PaymentDate

FROM Payment

JOIN ServicePackage 
ON Payment.RecordNumber = ServicePackage.RecordNumber

JOIN Car 
ON ServicePackage.PlateNumber = Car.PlateNumber

JOIN Package 
ON ServicePackage.PackageNumber = Package.PackageNumber

ORDER BY Payment.PaymentDate DESC
";

$result = $conn->query($query);

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo "<tr>

<td>".$row['PlateNumber']."</td>
<td>".$row['PackageName']."</td>
<td>".$row['PackageDescription']."</td>
<td>".$row['AmountPaid']." RWF</td>
<td>".$row['PaymentDate']."</td>

</tr>";

}

}else{

echo "<tr><td colspan='5'>No records found</td></tr>";

}

?>

</table>

<br>

<a href="dashboard.php">
<button class="backbtn">Back</button>
</a>

</div>