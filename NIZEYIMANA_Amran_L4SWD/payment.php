<?php
include("connection.php");

if(isset($_POST['save'])){

$record=$_POST['record'];
$amount=$_POST['amount'];
$date=$_POST['date'];

$conn->query("INSERT INTO Payment(RecordNumber,AmountPaid,PaymentDate)
VALUES('$record','$amount','$date')");
$conn->query("INSERT INTO activities(activity)
VALUES('Payment received: $amount')");
}
?>

<link rel="stylesheet" href="style.css">

<?php include("sidebar.php"); ?>

<div class="main">

<h2>Payment</h2>

<form method="POST">

<input name="record" placeholder="Service Record Number">

<input name="amount" placeholder="Amount Paid">

<input type="date" name="date">

<button name="save">pay</button>

</form>
<?php
$result=$conn->query("
SELECT Payment.PaymentNumber,Car.PlateNumber,Payment.AmountPaid,Payment.PaymentDate
FROM Payment
JOIN ServicePackage ON Payment.RecordNumber=ServicePackage.RecordNumber
JOIN Car ON ServicePackage.PlateNumber=Car.PlateNumber
");
?>

<h3>Payment Records</h3>

<table>

<tr>
<th>Payment No</th>
<th>Plate Number</th>
<th>Amount Paid</th>
<th>Payment Date</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?=$row['PaymentNumber']?></td>
<td><?=$row['PlateNumber']?></td>
<td><?=$row['AmountPaid']?></td>
<td><?=$row['PaymentDate']?></td>

</tr>

<?php } ?>

</table>

<a href="dashboard.php">
<button class="backbtn">Back</button>
</a>

</div>