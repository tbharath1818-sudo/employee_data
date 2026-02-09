<?php
$conn = mysqli_connect("localhost","root","","company");
if(!$conn){
  die("DB Connection Failed");
}
session_start();
?>