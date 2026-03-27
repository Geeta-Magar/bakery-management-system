<?php 
include("includes/db.php"); 
session_start();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Bakery Shop</title>
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<!-- Navbar -->
<header>
  <nav class="navbar">
       <div class="logo">
            <a href="index.php">
                <img src="images/sweetblisslogo.webp" alt="">
            </a>

       </div>

    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="#">Products</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#">Contact</a></li>
    </ul>

    <?php if(isset($_SESSION['user'])): ?>
      <a href="logout.php" class="login-btn">Logout</a>
    <?php else: ?>
      <a href="login.php" class="login-btn">Login</a>
    <?php endif; ?>
  </nav>
</header>

<!-- Slider Section -->
<section class="slider">
  <!-- <div class="slide">
    <img src="images/banner.avif" alt="Bakery Slide 1">
    <div class="slide-text">
      <h1>Freshly Baked Every Day 🍰</h1>
      <p>Delicious cakes, breads & pastries made with love.</p>
    </div>
  </div> -->

  <div class="slide">
    <img src="images/banner2.jfif" alt="Bakery Slide 2">
    <div class="slide-text">
      <h1>Sweet Delights for Every Occasion 🎂</h1>
      <p>From birthdays to celebrations, we’ve got you covered.</p>
    </div>
  </div>

  <!-- <div class="slide">
    <img src="images/banner3.avif" alt="Bakery Slide 3">
    <div class="slide-text">
      <h1>Fresh Breads & Pastries 🥐</h1>
      <p>Enjoy warm, freshly baked bread and buttery pastries.</p>
    </div>
  </div> -->
</section>

<!-- Bakery Items Section -->
<section class="products" id="products">
  <h2>Our Bakery Items</h2>

  <div class="product-grid">
    <div class="card">
      <img src="images/cinnamonroll.jpg" alt="Cinnamon Roll">
      <h3>Cinnamon Roll</h3>
      <p>Soft and sweet rolls topped with icing.</p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/chocolatecake.jfif" alt="Chocolate Cake">
      <h3>Chocolate Cake</h3>
      <p>Rich and moist chocolate cake for chocolate lovers.</p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/cupcake.jfif" alt="Cupcake">
      <h3>Cupcake</h3>
      <p>Mini treats, perfect for snacks and parties.</p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/croissant.jfif" alt="Croissant">
      <h3>Croissant</h3>
      <p>Flaky and buttery French pastry baked fresh daily.</p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/donuts.jfif" alt="Donut">
      <h3>Donut</h3>
      <p>Soft, sweet, and glazed for the perfect treat.</p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/cheesecake.jfif" alt="Cheesecake">
      <h3>Cheesecake</h3>
      <p>Creamy, delicious cheesecake with a buttery crust.</p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/applepie.jfif" alt="Apple pie">
      <h3>Apple pie</h3>
      <p>A golden, flaky crust filled with warm spiced apples.</p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/brownies.jfif" alt="Brownies">
      <h3>Brownies</h3>
      <p> A rich, fudgy square bursting with chocolate flavor</p>
      <button>Order Now</button>
    </div>
  </div>
</section>


<!-- Products Section -->

<section class="products" id="products">
  <h2>Our Products</h2>

  <div class="product-grid">
    <?php
    $result = $conn->query("SELECT * FROM items");
    while($row = $result->fetch_assoc()){
      echo "
      <div class='card'>
        <img src='images/".$row['image']."'>
        <h3>".$row['name']."</h3>
        <p>$".$row['price']."</p>
      </div>";
    }
    ?>

    <div class="card">
      <img src="images/chocolatecake.jpg" alt="Chocolate Cake">
      <h3>Chocolate Cake</h3>
      <p>Rich and moist chocolate cake for chocolate lovers.</p>
      <p><strong>Price: $15</strong></p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/cupcake.jpg" alt="Cupcake">
      <h3>Cupcake</h3>
      <p>Mini treats, perfect for snacks and parties.</p>
      <p><strong>Price: $3 each</strong></p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/croissant.jpg" alt="Croissant">
      <h3>Croissant</h3>
      <p>Flaky and buttery French pastry baked fresh daily.</p>
      <p><strong>Price: $4</strong></p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/donut.jpg" alt="Donut">
      <h3>Donut</h3>
      <p>Soft, sweet, and glazed for the perfect treat.</p>
      <p><strong>Price: $2</strong></p>
      <button>Order Now</button>
    </div>

    <!-- Second row -->
    <div class="card">
      <img src="images/cheesecake.jpg" alt="Cheesecake">
      <h3>Cheesecake</h3>
      <p>Creamy, delicious cheesecake with a buttery crust.</p>
      <p><strong>Price: $18</strong></p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/baguette.jpg" alt="Baguette">
      <h3>Baguette</h3>
      <p>Classic French bread with a crispy crust and soft inside.</p>
      <p><strong>Price: $5</strong></p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/muffin.jpg" alt="Muffin">
      <h3>Muffin</h3>
      <p>Soft and fluffy muffins with chocolate or blueberry options.</p>
      <p><strong>Price: $3.5</strong></p>
      <button>Order Now</button>
    </div>

    <div class="card">
      <img src="images/tart.jpg" alt="Fruit Tart">
      <h3>Fruit Tart</h3>
      <p>Fresh fruits on a buttery crust with creamy filling.</p>
      <p><strong>Price: $12</strong></p>
      <button>Order Now</button>
    </div>

  </div>
</section>

<!-- About -->
<section class="about">
  <div class="about-text">
    <h2>About Us</h2>
    <p>We bake fresh and tasty items every day using high-quality ingredients.</p>
  </div>
  <img src="images/bakery.jpg" alt="Bakery">
</section>

<!-- Footer -->
<footer>
  <p>© 2026 Sweet Bakery | All Rights Reserved</p>
</footer>

</body>
</html>