<?php
include "db.php";
if(!isset($_SESSION['login'])){
  header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Employee Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<a href="logout.php" class="logout">Logout</a>
<h2>Employee Dashboard</h2>

<form method="post" action="add_employee.php">
  <input type="text" name="name" placeholder="Employee Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="text" name="designation" placeholder="Designation" required>
  <input type="number" name="salary" placeholder="Salary" required>
  <button>Add Employee</button>
</form>

<hr>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Designation</th>
<th>Salary</th>
</tr>

<?php
$data = mysqli_query($conn,"SELECT * FROM employees");
while($row = mysqli_fetch_assoc($data)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['designation']; ?></td>
<td><?php echo $row['salary']; ?></td>
</tr>
<?php } ?>

</table>
</body>
</html>