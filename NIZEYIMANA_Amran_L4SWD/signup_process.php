<?php
include("connection.php");

$user=$_POST['username'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

$conn->query("INSERT INTO users(username,password) VALUES('$user','$pass')");

header("Location: login.php");
?>