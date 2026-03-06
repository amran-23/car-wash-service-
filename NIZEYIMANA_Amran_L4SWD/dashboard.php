<?php
session_start();
include("connection.php");

if(!isset($_SESSION['user'])){
header("Location: login.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="sidebar">

<h2>CWSMS</h2>

<a href="dashboard.php">Dashboard</a>
<a href="car.php">Cars</a>
<a href="package.php">Packages</a>
<a href="service.php">Services</a>
<a href="payment.php">Payments</a>
<a href="report.php">Reports</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>Dashboard</h1>

<div class="card">

<h3>About CWSMS</h3>

<p>
Car Washing Sales Management System (CWSMS) is a web-based system developed
to help SmartPark manage car washing services efficiently. The system records
car details, service packages, service records and payments. It helps the
receptionist manage data digitally instead of using manual paper records.
CWSMS also generates reports and tracks daily car washing activities in
the company.
</p>

</div>

<div class="card">

<h3>Recent System Activities</h3>

<table>

<tr>
<th>Activity</th>
<th>Date</th>
</tr>

<?php

$q=$conn->query("SELECT * FROM activities ORDER BY activity_date DESC LIMIT 10");

while($row=$q->fetch_assoc()){

echo "<tr>
<td>".$row['activity']."</td>
<td>".$row['activity_date']."</td>
</tr>";

}

?>

</table>

</div>

</div>