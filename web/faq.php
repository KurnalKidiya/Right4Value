<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQ - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Specific styles for faq.php to override/add to style.css */
    .faq-container {
      max-width: 800px;
      margin: 20px auto;
      padding: 20px;
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .faq-item {
      margin-bottom: 15px;
      border: 1px solid #eee;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .faq-question {
      background-color: #3498db;
      color: white;
      padding: 15px;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: bold;
      font-size: 1.1em;
      transition: background-color 0.3s ease;
    }
    .faq-question:hover {
        background-color: #2980b9;
    }
    .faq-question .arrow {
      font-size: 1.2em;
      transition: transform 0.3s ease;
    }
    .faq-question.active .arrow {
      transform: rotate(180deg);
    }
    .faq-answer {
      background-color: #ecf0f1;
      padding: 15px;
      border-top: 1px solid #ddd;
      display: none; /* Hidden by default */
      color: #444;
      text-align: left;
      line-height: 1.6;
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

  <div class="container faq-container">
    <h1 class="section-title">Frequently Asked Questions</h1>

    <div class="faq-item">
      <div class="faq-question" onclick="toggleAnswer(this)">
        Q: Do you offer financing options for new and used cars?
        <span class="arrow">▼</span>
      </div>
      <div class="faq-answer">
        <p>Yes, we provide a wide range of flexible financing options tailored to your budget and credit history. Our finance team works with multiple lenders to ensure you get the best rates possible. You can even use our online EMI calculator on the <a href="financing.php">Financing page</a> to estimate your monthly payments.</p>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question" onclick="toggleAnswer(this)">
        Q: Can I trade in my old car?
        <span class="arrow">▼</span>
      </div>
      <div class="faq-answer">
        <p>Absolutely! We accept trade-ins for both new and used car purchases. Our appraisal experts will provide a fair market value for your current vehicle, which can then be applied towards your new purchase. Contact us or visit our dealership for an evaluation.</p>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question" onclick="toggleAnswer(this)">
        Q: What kind of warranty do your vehicles come with?
        <span class="arrow">▼</span>
      </div>
      <div class="faq-answer">
        <p>All our brand-new vehicles come with a full manufacturer's warranty. For our certified pre-owned vehicles, we offer various extended warranty packages to provide you with peace of mind. Details vary by vehicle, so please inquire with our sales team.</p>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question" onclick="toggleAnswer(this)">
        Q: How can I schedule a test drive?
        <span class="arrow">▼</span>
      </div>
      <div class="faq-answer">
        <p>Scheduling a test drive is easy! You can call us directly, fill out the contact form on our <a href="contact.php">Contact Us page</a>, or simply visit our dealership during business hours. We recommend scheduling in advance to ensure the vehicle of your choice is available.</p>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question" onclick="toggleAnswer(this)">
        Q: Do you offer after-sales services and maintenance?
        <span class="arrow">▼</span>
      </div>
      <div class="faq-answer">
        <p>Yes, our state-of-the-art service center offers a full range of after-sales services, including routine maintenance, repairs, and genuine parts replacement. Our certified technicians are dedicated to keeping your vehicle in top condition. Visit our <a href="services.php">Services page</a> for more details.</p>
      </div>
    </div>

  </div>

  <footer>
    <p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

  <script>
    function toggleAnswer(element) {
      const answer = element.nextElementSibling;
      const arrow = element.querySelector(".arrow");
      const isActive = answer.style.display === "block";

      // Close all other open answers
      document.querySelectorAll(".faq-answer").forEach(a => a.style.display = "none");
      document.querySelectorAll(".faq-question").forEach(q => q.classList.remove("active"));
      document.querySelectorAll(".faq-question .arrow").forEach(arr => arr.textContent = "▼");


      // Toggle current answer
      if (!isActive) {
        answer.style.display = "block";
        element.classList.add("active");
        arrow.textContent = "▲";
      }
    }
  </script>

</body>
</html>