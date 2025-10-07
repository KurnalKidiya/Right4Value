<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Financing - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Specific styles for financing.php to override/add to style.css */
    .center-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }
    .emi-box {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      max-width: 550px;
      margin: 20px auto;
      text-align: left;
    }
    .emi-box h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }
    .emi-box label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      font-weight: bold;
      color: #555;
    }
    .emi-box input[type="number"] {
      width: calc(100% - 20px);
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1em;
    }
    .emi-box input[type="number"]:focus {
        border-color: #3498db;
        outline: none;
    }
    .emi-box button {
      margin-top: 25px;
      padding: 12px 25px;
      width: 100%;
      font-size: 1.1em;
    }
    #emiResult {
      margin-top: 30px;
      font-size: 1.5em;
      color: #27ae60; /* Green */
      font-weight: bold;
      text-align: center;
      background-color: #e8f5e9;
      padding: 15px;
      border-radius: 8px;
      border: 1px solid #c8e6c9;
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

  <div class="center-wrapper">
    <h1 class="section-title">Financing Options</h1>
    <p style="max-width: 800px; text-align: center; margin-bottom: 30px; font-size: 1.1em; color: #444;">
        We offer competitive financing options for all customers, including EMI plans tailored to your budget. Use our calculator below to estimate your monthly payments.
    </p>

    <div class="emi-box">
      <h2>EMI Calculator</h2>
      <label for="amount">Loan Amount (₹):</label>
      <input type="number" id="amount" placeholder="e.g. 500000" required>

      <label for="interest">Annual Interest Rate (%):</label>
      <input type="number" id="interest" placeholder="e.g. 8.5" step="0.1" required>

      <label for="tenure">Loan Tenure (Years):</label>
      <input type="number" id="tenure" placeholder="e.g. 5" required>

      <button class="btn" onclick="calculateEMI()">Calculate EMI</button>

      <div id="emiResult"></div>
    </div>
  </div>

  <footer>
    <p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

  <script>
    function calculateEMI() {
      const amount = parseFloat(document.getElementById('amount').value);
      const annualRate = parseFloat(document.getElementById('interest').value);
      const tenureYears = parseInt(document.getElementById('tenure').value);

      if (isNaN(amount) || isNaN(annualRate) || isNaN(tenureYears) || amount <= 0 || annualRate <= 0 || tenureYears <= 0) {
        document.getElementById('emiResult').innerText = "Please enter valid positive input values for all fields.";
        document.getElementById('emiResult').style.color = "#c0392b"; /* Red for error */
        document.getElementById('emiResult').style.backgroundColor = "#fbe9e7";
        document.getElementById('emiResult').style.borderColor = "#ef9a9a";
        return;
      }

      const r = (annualRate / 12) / 100; // Monthly interest rate
      const n = tenureYears * 12; // Total number of payments

      // EMI formula: P * r * (1 + r)^n / ((1 + r)^n - 1)
      const emi = (amount * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
      const emiRounded = emi.toFixed(2);

      document.getElementById('emiResult').innerText = `Estimated Monthly EMI: ₹${emiRounded}`;
      document.getElementById('emiResult').style.color = "#27ae60"; /* Green for success */
      document.getElementById('emiResult').style.backgroundColor = "#e8f5e9";
      document.getElementById('emiResult').style.borderColor = "#c8e6c9";
    }
  </script>

</body>
</html>