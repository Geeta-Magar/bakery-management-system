<?php
include("../includes/db.php");
$id = $_GET['id'];
$item = $conn->query("SELECT * FROM items WHERE id=$id")->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $conn->query("UPDATE items SET name='$name', price='$price' WHERE id=$id");
    echo "Item updated!";
}
?>
<form method="POST">
  <input type="text" name="name" value="<?php echo $item['name']; ?>"><br>
  <input type="number" step="0.01" name="price" value="<?php echo $item['price']; ?>"><br>
  <button type="submit">Update Item</button>
</form>
