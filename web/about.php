<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav>
    <a href="index.php">Home</a>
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

  <div class="container">
    <h1 class="section-title">About Our Dealership</h1>
    <div class="about-content">
      <div class="about-text">
        <p>Established in 2024, Right4Value has built a reputation for excellence by offering reliable cars, honest pricing, and outstanding service. We are committed to providing a seamless and enjoyable car buying experience.</p>
        <p>Our mission is to make the car buying process simple, transparent, and enjoyable for every customer. Whether you're looking for a brand-new vehicle or a quality used car, we have something for everyone.</p>
        <p>We also offer a full range of after-sales services, including flexible financing options, comprehensive maintenance, and extended warranties to ensure your peace of mind.</p>
        <button class="btn" onclick="showFact()">Discover More Facts</button>
        <p id="fact" style="margin-top: 20px; font-style: italic; color: #555;"></p>
      </div>
      <div class="about-image">
        <img src="images/dealership.jpg" alt="Our Dealership Showroom">
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

  <script>
    function showFact() {
      const facts = [
        "We’ve sold over 50,000 cars since opening!",
        "More than 70% of our customers return for their next vehicle.",
        "Our mechanics have a combined 200 years of experience.",
        "We plant a tree for every car sold, contributing to a greener planet."
      ];
      const randomFact = facts[Math.floor(Math.random() * facts.length)];
      document.getElementById("fact").textContent = randomFact;
    }
  </script>

</body>
</html>