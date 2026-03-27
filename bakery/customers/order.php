<?php
session_start();
include("../includes/db.php");
$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $item_id = $_POST['item_id'];
    $qty = $_POST['quantity'];
    $conn->query("INSERT INTO orders (user_id, item_id, quantity) VALUES ('$user_id','$item_id','$qty')");
    echo "Order placed!";
}

$result = $conn->query("SELECT * FROM items");
?>
<form method="POST">
  <select name="item_id">
    <?php while($row = $result->fetch_assoc()){ ?>
      <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
    <?php } ?>
  </select><br>
  <input type="number" name="quantity" min="1" required><br>
  <button type="submit">Place Order</button>
</form>
