<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'customer'){ 
    header("Location: ../login.php"); exit; 
}
?>
<!DOCTYPE html>
<html>
<head><title>Customer Dashboard</title></head>
<body>
  <h1>Welcome, Customer!</h1>
  <a href="order.php">Order Items</a> |
  <a href="my_orders.php">My Orders</a> |
  <a href="../logout.php">Logout</a>
</body>
</html>
