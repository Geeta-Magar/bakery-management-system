<?php
include("../includes/db.php");
$id = $_GET['id'];
$conn->query("UPDATE orders SET status='cancelled' WHERE id=$id");
header("Location: my_orders.php");
?>

