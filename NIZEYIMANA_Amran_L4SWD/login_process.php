<?php
session_start();
include("connection.php");

$user=$_POST['username'];
$pass=$_POST['password'];

$q=$conn->query("SELECT * FROM users WHERE username='$user'");

$data=$q->fetch_assoc();

if($data && password_verify($pass,$data['password'])){
    $_SESSION['user']=$user;
    header("Location: dashboard.php");
}else{
    echo "Invalid Login";
}
?>