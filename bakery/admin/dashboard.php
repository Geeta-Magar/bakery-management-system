<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){ 
    header("Location: ../login.php"); exit; 
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body>
  <h1>Admin Dashboard</h1>
  <a href="add_item.php">Add Bakery Item</a> |
  <a href="view_orders.php">View Orders</a> |
  <a href="../logout.php">Logout</a>
</body>
</html>
