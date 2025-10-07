<?php
session_start();
require_once 'config.php';

// Check login session
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php?redirect=purchases.php&message=Please login to view your purchases.");
    exit();
}

$user_id = (int)$_SESSION['id'];

// Fetch user purchases joined with car details
$query = "
    SELECT p.*, 
           c.model, c.year, c.image, c.type, c.price 
    FROM purchases p
    JOIN cars c ON p.car_id = c.id
    WHERE p.user_id = ?
    ORDER BY p.purchase_date DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$purchases = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Purchases - Right4Value Cars</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {font-family: 'Segoe UI', sans-serif; background-color: #f4f6f8; margin: 0;}
    nav {background-color: #2c3e50; padding: 12px; text-align: center;}
    nav a {color: white; margin: 0 15px; text-decoration: none; font-weight: 500;}
    nav a:hover {text-decoration: underline;}
    .container {max-width: 1000px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);}
    h1 {text-align: center; color: #2c3e50; margin-bottom: 25px;}
    .purchase-card {display: flex; align-items: center; border-bottom: 1px solid #ddd; padding: 15px 0;}
    .purchase-card:last-child {border-bottom: none;}
    .purchase-card img {width: 180px; height: 120px; object-fit: cover; border-radius: 10px; margin-right: 20px;}
    .purchase-info {flex: 1;}
    .purchase-info h3 {margin: 0; color: #34495e;}
    .purchase-info p {margin: 4px 0; color: #555;}
    .status {padding: 4px 10px; border-radius: 6px; font-weight: bold; text-transform: capitalize; font-size: 0.9em;}
    .pending {background: #fff3cd; color: #856404;}
    .approved {background: #d4edda; color: #155724;}
    .rejected {background: #f8d7da; color: #721c24;}
    .cancelled {background: #e2e3e5; color: #383d41;}
    .empty {text-align: center; padding: 50px; color: #888;}
    footer {text-align: center; padding: 15px; color: #777;}
    @media(max-width: 768px) {
      .purchase-card {flex-direction: column; text-align: center;}
      .purchase-card img {width: 100%; height: auto; margin-bottom: 10px;}
    }
  </style>
</head>
<body>

<nav>
  <a href="index.php">Home</a>
  <a href="inventory.php">Inventory</a>
  <a href="buy.php">Buy</a>
  <a href="purchases.php">My Purchases</a>
  <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['fullname']); ?>)</a>
</nav>

<div class="container">
  <h1>My Purchases</h1>

  <?php if (empty($purchases)): ?>
    <div class="empty">
      <p>You haven’t made any purchases yet.</p>
      <a href="inventory.php" class="btn">Browse Cars</a>
    </div>
  <?php else: ?>
    <?php foreach ($purchases as $p): ?>
      <div class="purchase-card">
        <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['model']); ?>">
        <div class="purchase-info">
          <h3><?php echo htmlspecialchars($p['year'] . ' ' . $p['model']); ?></h3>
          <p><strong>Type:</strong> <?php echo ucfirst($p['type']); ?></p>
          <p><strong>Total Amount:</strong> ₹<?php echo number_format($p['total_amount'], 2); ?></p>
          <p><strong>Payment Method:</strong> 
              <?php 
                $method = str_replace('_', ' ', $p['payment_method']);
                echo ucfirst($method);
              ?>
          </p>

          <?php if ($p['payment_method'] === 'emi'): ?>
            <p><strong>Down Payment:</strong> ₹<?php echo number_format($p['down_payment'], 2); ?></p>
            <p><strong>Tenure:</strong> <?php echo $p['emi_months']; ?> months</p>
            <p><strong>Monthly EMI:</strong> ₹<?php echo number_format($p['monthly_emi'], 2); ?></p>
          <?php endif; ?>

          <p><strong>Status:</strong> 
            <span class="status <?php echo strtolower($p['status']); ?>">
              <?php echo ucfirst($p['status']); ?>
            </span>
          </p>

          <p><small><em>Purchased on: <?php echo date("d M Y, h:i A", strtotime($p['purchase_date'])); ?></em></small></p>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<footer>
  &copy; 2025 Right4Value Car Dealership. All rights reserved.
</footer>

</body>
</html>
