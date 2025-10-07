<?php
session_start();
require_once 'config.php'; // Include DB connection

$status = 'new'; // Filter for new cars
$cars_query = "SELECT * FROM cars WHERE status = ? ORDER BY year DESC";
$stmt = $conn->prepare($cars_query);
$stmt->bind_param("s", $status);
$stmt->execute();
$new_cars_result = $stmt->get_result();
$new_cars = [];
if ($new_cars_result->num_rows > 0) {
    while ($row = $new_cars_result->fetch_assoc()) {
        $new_cars[] = $row;
    }
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Cars - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Specific styles for newcar.php to override/add to style.css */
    .car-list-container {
      max-width: 800px;
      margin: 20px auto;
      background-color: #ffffff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .car-list-container ul {
      list-style-type: none;
      padding: 0;
    }
    .car-list-container li {
      background-color: #f4f7f6;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 10px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
      text-align: left;
      font-size: 1.1em;
      font-weight: bold;
      color: #2c3e50;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .car-list-container li:hover {
      background-color: #e9f0f3;
      transform: translateX(5px);
    }
    .car-list-container li .buy-link {
      margin-left: 10px;
      font-size: 0.9em;
      background-color: #27ae60;
      color: white;
      padding: 5px 10px;
      border-radius: 3px;
      text-decoration: none;
    }
    .car-list-container li .buy-link:hover {
      background-color: #219a52;
    }
    #carPreview {
      margin-top: 30px;
      text-align: center;
    }
    #carPreview img {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      display: none; /* Hidden by default */
      margin: 0 auto;
    }
    #carPreview p {
        margin-top: 15px;
        font-size: 1.2em;
        color: #555;
    }
    .no-login-buy {
      background-color: #e74c3c;
      color: white;
      padding: 5px 10px;
      border-radius: 3px;
      text-decoration: none;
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
    <a href="purchases.php">My Purchases</a> <!-- New link -->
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
    <h1 class="section-title">Our Brand New Cars</h1>

    <div class="car-list-container">
        <ul>
            <?php if (empty($new_cars)): ?>
                <li>No new cars available at the moment.</li>
            <?php else: ?>
                <?php foreach ($new_cars as $car): ?>
                    <li onclick="showCarDetails('<?php echo $car['year'] . ' ' . htmlspecialchars($car['model']); ?>', '<?php echo htmlspecialchars($car['image']); ?>', '₹<?php echo number_format($car['price'], 0, '.', ','); ?>')">
                        <span><?php echo $car['year'] . ' ' . htmlspecialchars($car['model']); ?> - <?php echo htmlspecialchars($car['description'] ?? ''); ?></span>
                        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                            <a href="buy.php?car_id=<?php echo $car['id']; ?>" class="buy-link">Buy Now</a>
                        <?php else: ?>
                            <a href="login.php" class="no-login-buy">Login to Buy</a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>

    <div id="carPreview">
      <img id="carImage" src="" alt="Car Preview" style="max-width: 500px;">
      <p id="carName"></p>
      <p id="carPrice"></p>
    </div>
  </div>

  <footer>
    <p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

  <script>
    function showCarDetails(name, imagePath, price) {
      const carImage = document.getElementById("carImage");
      const carName = document.getElementById("carName");
      const carPrice = document.getElementById("carPrice");

      carImage.src = imagePath;
      carName.textContent = name;
      carPrice.textContent = `Price: ${price}`;
      carImage.style.display = "block"; // Show the image
    }
  </script>

</body>
</html>