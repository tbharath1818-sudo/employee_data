<?php
include "db.php";

$user = $_POST['username'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$res = mysqli_query($conn,$sql);

if(mysqli_num_rows($res)==1){
  $_SESSION['login'] = true;
  header("Location: dashboard.php");
}else{
  echo "Invalid Login";
}
?>