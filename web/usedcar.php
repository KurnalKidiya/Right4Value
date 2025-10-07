<?php
session_start();
require_once 'config.php'; // Include DB connection

$status = 'used'; // Filter for used cars
$cars_query = "SELECT * FROM cars WHERE status = ? ORDER BY year DESC";
$stmt = $conn->prepare($cars_query);
$stmt->bind_param("s", $status);
$stmt->execute();
$used_cars_result = $stmt->get_result();
$used_cars = [];
if ($used_cars_result->num_rows > 0) {
    while ($row = $used_cars_result->fetch_assoc()) {
        $used_cars[] = $row;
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
  <title>Used Cars - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Specific styles for usedcar.php to override/add to style.css */
    .filter-box {
      text-align: center;
      margin-bottom: 30px;
      background-color: #f4f7f6;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }
    .filter-box label {
      font-weight: bold;
      color: #555;
      margin-right: 5px;
    }
    .filter-box input[type="number"] {
      padding: 8px;
      width: 120px;
      margin-right: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1em;
    }
    .filter-box button {
      padding: 10px 20px;
      font-size: 1em;
    }
    .used-car-list {
      list-style-type: none;
      padding: 0;
      max-width: 800px;
      margin: 20px auto;
    }
    .used-car-list li {
      background-color: #ffffff;
      margin-bottom: 15px;
      padding: 15px;
      border-radius: 8px;
      border: 1px solid #ddd;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      display: flex;
      align-items: center;
      gap: 20px;
      text-align: left;
      justify-content: space-between; /* Space for buy button on right */
    }
    .used-car-list li img {
        width: 150px;
        height: 100px;
        object-fit: cover;
        border-radius: 5px;
        flex-shrink: 0; /* Prevent image from shrinking */
    }
    .used-car-list li .car-details {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .used-car-list li h3 {
        margin: 0 0 5px 0;
        color: #2c3e50;
        text-align: left;
    }
    .used-car-list li p {
        margin: 0 0 5px 0;
        color: #666;
    }
    .used-car-list .price {
      font-weight: bold;
      color: #27ae60; /* Green */
      font-size: 1.2em;
      margin-top: 5px;
      display: block;
    }
    .buy-link {
      background-color: #27ae60; /* Green */
      color: white;
      padding: 8px 15px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      font-size: 0.9em;
      transition: background-color 0.3s ease;
      white-space: nowrap;
    }
    .buy-link:hover {
      background-color: #219a52;
    }
    .no-login-buy {
      background-color: #e74c3c; /* Red */
      color: white;
      padding: 8px 15px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      font-size: 0.9em;
      transition: background-color 0.3s ease;
    }
    .no-login-buy:hover {
      background-color: #c0392b;
    }
    .no-cars-message {
      text-align: center;
      color: #666;
      font-style: italic;
      padding: 20px;
      list-style: none;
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
    <a href="purchases.php">My Purchases</a> <!-- New link for viewing purchases -->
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
    <h1 class="section-title">Our Quality Pre-Owned Cars</h1>

    <div class="filter-box">
      <label for="minPrice">Min Price: ₹</label>
      <input type="number" id="minPrice" placeholder="e.g. 500000">
      <label for="maxPrice">Max Price: ₹</label>
      <input type="number" id="maxPrice" placeholder="e.g. 2000000">
      <button class="btn" onclick="filterUsedCars()">Filter</button>
      <button class="btn" onclick="clearFilters()" style="background-color: #95a5a6; margin-left: 10px;">Clear</button>
    </div>

    <ul id="usedCarList" class="used-car-list">
      <?php if (empty($used_cars)): ?>
          <li class="no-cars-message">No used cars available at the moment. Check back soon!</li>
      <?php else: ?>
          <?php foreach ($used_cars as $car): ?>
              <li data-price="<?php echo $car['price']; ?>">
                <img src="<?php echo htmlspecialchars($car['image']); ?>" alt="<?php echo $car['year']; ?> <?php echo htmlspecialchars($car['model']); ?>">
                <div class="car-details">
                    <h3><?php echo $car['year']; ?> <?php echo htmlspecialchars($car['model']); ?></h3>
                    <p>Mileage: <?php echo $car['mileage'] ?? 'N/A'; ?> km</p>
                    <p><?php echo htmlspecialchars($car['description'] ?? 'Reliable pre-owned vehicle.'); ?></p>
                    <span class="price">₹<?php echo number_format($car['price'], 0, '.', ','); ?></span>
                </div>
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

  <footer>
    <p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

  <script>
    function filterUsedCars() {
      const min = parseInt(document.getElementById("minPrice").value) || 0;
      const max = parseInt(document.getElementById("maxPrice").value) || Infinity;

      const cars = document.querySelectorAll("#usedCarList li:not(.no-cars-message)");

      let visibleCount = 0;
      cars.forEach(car => {
        const price = parseInt(car.getAttribute("data-price"));
        if (price >= min && price <= max) {
          car.style.display = "flex"; // Use flex to maintain layout
          visibleCount++;
        } else {
          car.style.display = "none";
        }
      });

      // Show/hide no-results message
      const noCarsMessage = document.querySelector("#usedCarList .no-cars-message");
      if (noCarsMessage) {
        noCarsMessage.style.display = "none";
      }
      if (visibleCount === 0 && cars.length > 0) {
        const message = document.createElement("li");
        message.className = "no-cars-message";
        message.textContent = "No used cars found matching your price criteria.";
        document.getElementById("usedCarList").appendChild(message);
      }
    }

    function clearFilters() {
      document.getElementById("minPrice").value = "";
      document.getElementById("maxPrice").value = "";
      const cars = document.querySelectorAll("#usedCarList li:not(.no-cars-message)");
      cars.forEach(car => {
        car.style.display = "flex";
      });
      // Remove dynamic no-results message if exists
      const dynamicMessage = document.querySelector("#usedCarList .no-cars-message:last-child");
      if (dynamicMessage && dynamicMessage.textContent.includes("matching your price criteria")) {
        dynamicMessage.remove();
      }
    }

    // Optional: Apply filters on Enter key in inputs
    document.addEventListener("DOMContentLoaded", () => {
      document.getElementById("minPrice").addEventListener("keypress", (e) => {
        if (e.key === "Enter") filterUsedCars();
      });
      document.getElementById("maxPrice").addEventListener("keypress", (e) => {
        if (e.key === "Enter") filterUsedCars();
      });
    });
  </script>

</body>
</html>
