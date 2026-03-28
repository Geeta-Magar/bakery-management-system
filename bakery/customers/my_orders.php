<?php
session_start();
include("../includes/db.php");
$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT orders.id, items.name, orders.quantity, orders.status 
                        FROM orders 
                        JOIN items ON orders.item_id=items.id 
                        WHERE orders.user_id=$user_id");

while($row = $result->fetch_assoc()){
    echo $row['name']." x ".$row['quantity']." - Status: ".$row['status'];
    if($row['status'] == 'pending'){
        echo " <a href='cancel_order.php?id=".$row['id']."'>Cancel</a>";
    }
    echo "<br>";
}
?>
