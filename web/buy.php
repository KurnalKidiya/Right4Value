<?php
session_start();
require_once 'config.php'; // Include DB connection

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php?redirect=buy.php&message=Please login to purchase a car.");
    exit();
}

// Fetch car details from DB
$car_id = isset($_GET['car_id']) ? (int)$_GET['car_id'] : 0;
$car = null;
$error_message = '';
$success_message = '';

if ($car_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $car = $result->fetch_assoc();
    } else {
        $error_message = "Car not found or unavailable.";
    }
    $stmt->close();
} else {
    $error_message = "Invalid car selection.";
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && $car) {
    $payment_method = trim($_POST['payment_method']);
    $total_amount = (float)$car['price'];
    $down_payment = 0.00;
    $emi_months = null;
    $monthly_emi = null;

    // Validation
    if (!in_array($payment_method, ['full_payment', 'emi', 'cash', 'credit_card'])) {
        $error_message = "Invalid payment method selected.";
    } elseif ($payment_method === 'emi') {
        $down_payment = (float)($_POST['down_payment'] ?? 0);
        $emi_months = (int)($_POST['emi_months'] ?? 0);
        if ($down_payment < 0 || $down_payment >= $total_amount || $emi_months <= 0 || !in_array($emi_months, [12, 24, 36, 48, 60])) {
            $error_message = "Invalid EMI details. Down payment must be between 0 and total price, and tenure must be 12–60 months.";
        } else {
            // EMI calculation (8.5% annual interest)
            $annual_rate = 8.5;
            $monthly_rate = ($annual_rate / 12) / 100;
            $loan_amount = $total_amount - $down_payment;
            $n = $emi_months;
            if ($monthly_rate > 0) {
                $monthly_emi = ($loan_amount * $monthly_rate * pow(1 + $monthly_rate, $n)) / (pow(1 + $monthly_rate, $n) - 1);
            } else {
                $monthly_emi = $loan_amount / $n;
            }
            $monthly_emi = round($monthly_emi, 2);
        }
    } elseif ($payment_method === 'credit_card') {
        $card_number = trim($_POST['card_number'] ?? '');
        $expiry = trim($_POST['expiry'] ?? '');
        $cvv = trim($_POST['cvv'] ?? '');
        if (empty($card_number) || empty($expiry) || empty($cvv) || strlen(preg_replace('/\s+/', '', $card_number)) < 13 || strlen($cvv) !== 3) {
            $error_message = "Invalid credit card details.";
        }
    }

    // Insert into purchases table
    if (empty($error_message)) {
        $user_id = (int)$_SESSION['id'];
        $stmt = $conn->prepare("INSERT INTO purchases (user_id, car_id, payment_method, total_amount, down_payment, emi_months, monthly_emi, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iisddds", $user_id, $car_id, $payment_method, $total_amount, $down_payment, $emi_months, $monthly_emi);
        if ($stmt->execute()) {
            $success_message = "Purchase request submitted successfully! Redirecting to My Purchases...";
            header("Refresh: 2; url=purchases.php?success=1");
        } else {
            $error_message = "Error processing purchase. Please try again.";
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buy Car - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .buy-container {max-width:800px;margin:20px auto;padding:20px;background:#fff;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
    .car-details {text-align:center;margin-bottom:30px;padding:20px;background:#f4f7f6;border-radius:10px;}
    .car-details img {max-width:100%;height:250px;object-fit:cover;border-radius:10px;margin-bottom:15px;}
    .price {font-size:1.5em;color:#27ae60;font-weight:bold;}
    .form-group {margin-bottom:15px;}
    .message {padding:10px;margin:15px 0;border-radius:5px;text-align:center;font-weight:bold;}
    .message.success {background:#d4edda;color:#155724;}
    .message.error {background:#f8d7da;color:#721c24;}
  </style>
</head>
<body>

<nav>
  <a href="index.php">Home</a>
  <a href="inventory.php">Inventory</a>
  <a href="purchases.php">My Purchases</a>
  <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['fullname']); ?>)</a>
</nav>

<div class="container">
  <div class="buy-container">
    <h1>Purchase <?php echo $car ? htmlspecialchars($car['year'].' '.$car['model']) : 'Car'; ?></h1>

    <?php if (!empty($error_message)): ?>
      <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
      <p><a href="inventory.php" class="btn">Back to Inventory</a></p>

    <?php elseif ($car): ?>
      <div class="car-details">
        <img src="<?php echo htmlspecialchars($car['image']); ?>" alt="">
        <h2><?php echo htmlspecialchars($car['year'].' '.$car['model']); ?></h2>
        <p><strong>Type:</strong> <?php echo ucfirst(htmlspecialchars($car['type'])); ?></p>
        <p class="price">₹<?php echo number_format($car['price'], 0, '.', ','); ?></p>
      </div>

      <?php if (!empty($success_message)): ?>
        <div class="message success"><?php echo htmlspecialchars($success_message); ?></div>
      <?php else: ?>
        <form method="POST" onsubmit="return validatePurchaseForm()">
          <div class="form-group">
            <label><input type="radio" name="payment_method" value="credit_card" checked>Payment</label><br>

            <label><input type="radio" name="payment_method" value="credit_card"> Credit Card</label><br>
            <label><input type="radio" name="payment_method" value="emi"> EMI</label>
          </div>

          <div id="creditCardDetails" style="display:none;">
            <div class="form-group">
              <label>Card Number</label>
              <input type="text" name="card_number" id="card_number" maxlength="19">
            </div>
            <div class="form-group">
              <label>Expiry (MM/YY)</label>
              <input type="text" name="expiry" id="expiry" maxlength="5">
            </div>
            <div class="form-group">
              <label>CVV</label>
              <input type="text" name="cvv" id="cvv" maxlength="3">
            </div>
          </div>

          <div id="emiDetails" style="display:none;">
            <div class="form-group">
              <label>Down Payment (₹)</label>
              <input type="number" id="down_payment" name="down_payment" min="0" step="1000" onchange="calculateEMI()">
            </div>
            <div class="form-group">
              <label>Tenure (Months)</label>
              <select id="emi_months" name="emi_months" onchange="calculateEMI()">
                <option value="">Select</option>
                <option value="12">12</option>
                <option value="24">24</option>
                <option value="36">36</option>
                <option value="48">48</option>
                <option value="60">60</option>
              </select>
            </div>
            <div id="emiPreview" style="display:none;background:#e8f5e9;padding:10px;border-radius:8px;">
              <p><strong>Loan Amount:</strong> <span id="loanAmount">₹0</span></p>
              <p><strong>Monthly EMI:</strong> <span id="monthlyEMI">₹0</span></p>
              <p><strong>Total Payable:</strong> <span id="totalPayable">₹0</span></p>
            </div>
          </div>

          <button type="submit" class="btn" style="width:100%;">Confirm Purchase</button>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

<footer><p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p></footer>

<script>
const totalPrice = <?php echo $car ? (float)$car['price'] : 0; ?>;
const annualRate = 8.5;

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener("change", e => togglePaymentSection(e.target.value));
  });
});

function togglePaymentSection(method) {
  document.getElementById("creditCardDetails").style.display = method === "credit_card" ? "block" : "none";
  document.getElementById("emiDetails").style.display = method === "emi" ? "block" : "none";
  if (method !== "emi") document.getElementById("emiPreview").style.display = "none";
}

function calculateEMI() {
  const downPayment = parseFloat(document.getElementById("down_payment").value) || 0;
  const months = parseInt(document.getElementById("emi_months").value) || 0;
  const loanAmount = totalPrice - downPayment;
  if (downPayment >= totalPrice || months <= 0) {
    document.getElementById("emiPreview").style.display = "none";
    return;
  }
  const monthlyRate = (annualRate / 12) / 100;
  let emi = (loanAmount * monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 + monthlyRate, months) - 1);
  emi = Math.round(emi * 100) / 100;
  const totalPayable = Math.round((emi * months + downPayment) * 100) / 100;

  document.getElementById("loanAmount").textContent = "₹" + loanAmount.toLocaleString();
  document.getElementById("monthlyEMI").textContent = "₹" + emi.toLocaleString();
  document.getElementById("totalPayable").textContent = "₹" + totalPayable.toLocaleString();
  document.getElementById("emiPreview").style.display = "block";
}

function validatePurchaseForm() {
  const selected = document.querySelector('input[name="payment_method"]:checked').value;
  if (selected === "credit_card") {
    const card = document.getElementById("card_number").value.trim();
    const cvv = document.getElementById("cvv").value.trim();
    if (card.length < 13 || cvv.length !== 3) {
      alert("Please enter valid credit card details.");
      return false;
    }
  } else if (selected === "emi") {
    const dp = parseFloat(document.getElementById("down_payment").value);
    const months = parseInt(document.getElementById("emi_months").value);
    if (isNaN(dp) || dp < 0 || dp >= totalPrice || !months) {
      alert("Please enter valid EMI details.");
      return false;
    }
  }
  return true;
}
</script>

</body>
</html>
