<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Services - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Specific styles for services.php to override/add to style.css */
    .services-container {
      max-width: 800px;
      margin: 20px auto;
      padding: 20px;
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .service-card {
      background-color: #f4f7f6;
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-bottom: 15px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .service-title {
      background-color: #3498db;
      color: white;
      padding: 15px;
      margin: 0;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 1.2em;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }
    .service-title:hover {
        background-color: #2980b9;
    }
    .service-title .icon {
        font-size: 1.5em;
        margin-right: 10px;
    }
    .service-desc {
      padding: 15px;
      border-top: 1px solid #eee;
      display: none; /* Hidden by default */
      color: #444;
      text-align: left;
      line-height: 1.8;
    }
  </style>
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

  <div class="container services-container">
    <h1 class="section-title">Our Comprehensive Services</h1>

    <div class="service-card">
      <div class="service-title" onclick="toggleService('repair')"><span class="icon">🛠️</span> Car Repair & Maintenance</div>
      <div class="service-desc" id="repair">
        <p>From routine oil changes and tire rotations to complex engine diagnostics and repairs, our certified technicians are equipped to handle all your car's needs. We use genuine parts and state-of-the-art equipment to ensure your vehicle runs smoothly and safely.</p>
        <ul>
            <li>Engine Diagnostics & Repair</li>
            <li>Brake Service & Replacement</li>
            <li>Oil Change & Filter Replacement</li>
            <li>Tire Rotation & Balancing</li>
            <li>AC Service & Repair</li>
            <li>Scheduled Maintenance</li>
        </ul>
      </div>
    </div>

    <div class="service-card">
      <div class="service-title" onclick="toggleService('financing')"><span class="icon">💰</span> Flexible Financing Options</div>
      <div class="service-desc" id="financing">
        <p>Buying a car is a significant investment, and we're here to make it easier. Our finance experts work with a network of lenders to secure the best loan rates and terms for you, regardless of your credit history. Explore our customized financing solutions.</p>
        <ul>
            <li>Low-Interest Car Loans</li>
            <li>Flexible EMI Plans</li>
            <li>Trade-in Valuations</li>
            <li>Credit Assistance Programs</li>
        </ul>
      </div>
    </div>

    <div class="service-card">
      <div class="service-title" onclick="toggleService('warranty')"><span class="icon">🛡️</span> Extended Warranties & Insurance</div>
      <div class="service-desc" id="warranty">
        <p>Protect your investment with our range of extended warranty and insurance packages. Drive with peace of mind knowing you're covered against unexpected repairs and incidents.</p>
        <ul>
            <li>Comprehensive Extended Warranties</li>
            <li>Gap Insurance</li>
            <li>Vehicle Protection Plans</li>
            <li>Roadside Assistance</li>
        </ul>
      </div>
    </div>

    <div class="service-card">
      <div class="service-title" onclick="toggleService('detailing')"><span class="icon">✨</span> Car Detailing & Accessories</div>
      <div class="service-desc" id="detailing">
        <p>Keep your car looking its best with our professional detailing services. We also offer a wide range of genuine accessories to personalize and enhance your driving experience.</p>
        <ul>
            <li>Interior & Exterior Detailing</li>
            <li>Paint Protection & Ceramic Coating</li>
            <li>Genuine Car Accessories</li>
            <li>Customization Options</li>
        </ul>
      </div>
    </div>

  </div>

  <footer>
    <p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

  <script>
    function toggleService(id) {
      const element = document.getElementById(id);
      if (element.style.display === "none" || element.style.display === "") {
        element.style.display = "block";
      } else {
        element.style.display = "none";
      }
    }
  </script>

</body>
</html>