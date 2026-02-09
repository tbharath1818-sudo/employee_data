<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$designation = $_POST['designation'];
$salary = $_POST['salary'];

mysqli_query($conn,
"INSERT INTO employees (name,email,designation,salary)
VALUES ('$name','$email','$designation','$salary')");

header("Location: dashboard.php");
?>