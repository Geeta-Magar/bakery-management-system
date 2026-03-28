<?php
include("includes/db.php");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "customer"; // default role

    $conn->query("INSERT INTO users (username, password, role) VALUES ('$username','$password','$role')");
    echo "Registration successful! <a href='login.php'>Login here</a>";
}
?>
<form method="POST">
  <input type="text" name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Register</button>
</form>
