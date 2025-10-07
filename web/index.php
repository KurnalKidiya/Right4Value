<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Right4Value Car Dealership - Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav>
    
    <a href="about.php">About Us</a>
    <a href="inventory.php">Inventory</a>
    <a href="newcar.php">New Cars</a>
    <a href="usedcar.php">Used Cars</a>
    <a href="services.php">Services</a>
    <a href="financing.php">Financing</a>
    <a href="testimonials.php">Testimonials</a>
    <a href="contact.php">Contact Us</a>
    <a href="faq.php">FAQ</a>
    <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
        <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['fullname']); ?>)</a>
    <?php else: ?>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>

  <section class="hero">
    <h1>Welcome to Right4Value</h1>
    <p>Your trusted destination for new and used cars!</p>
    <a href="inventory.php" class="btn">Browse Our Inventory</a>
  </section>

  <div class="container">
    <h2 class="section-title">Featured Cars</h2>
    <div class="featured-cars">
      <div class="car-card">
        <img src="images/sedan.jpg" alt="2025 Sedan X">
        <h3>2025 Sedan X</h3>
        <p>Experience luxury and performance.</p>
        <p class="price">₹25,00,000</p>
        <a href="newcar.php" class="btn">View Details</a>
      </div>
      <div class="car-card">
        <img src="images/suv.jpg" alt="2024 SUV Pro">
        <h3>2024 SUV Pro</h3>
        <p>Adventure awaits with this powerful SUV.</p>
        <p class="price">₹30,00,000</p>
        <a href="newcar.php" class="btn">View Details</a>
      </div>
      <div class="car-card">
        <img src="images/hatchback.jpg" alt="2023 Hatchback Z">
        <h3>2023 Hatchback Z</h3>
        <p>Compact, efficient, and fun to drive.</p>
        <p class="price">₹18,00,000</p>
        <a href="usedcar.php" class="btn">View Details</a>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

</body>
</html>