<?php
session_start();
require_once 'config.php'; // Include DB connection

// Fetch all cars from database
$cars_query = "SELECT * FROM cars ORDER BY year DESC, id ASC";
$cars_result = $conn->query($cars_query);
$cars_data = [];
if ($cars_result && $cars_result->num_rows > 0) {
    while ($row = $cars_result->fetch_assoc()) {
        $cars_data[] = $row;
    }
} else {
    // Handle empty result
    $cars_data = [];
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inventory - Right4Value Car Dealership</title>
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
    <h1 class="section-title">Our Car Inventory</h1>

    <div class="filter-controls">
      <input type="text" id="searchBox" placeholder="Search by model, year, or type..." onkeyup="filterCars()">
      <select id="carTypeFilter" onchange="filterCars()">
        <option value="">All Types</option>
        <option value="sedan">Sedan</option>
        <option value="suv">SUV</option>
        <option value="hatchback">Hatchback</option>
        <option value="coupe">Coupe</option>
        <option value="crossover">Crossover</option>
      </select>
    </div>

    <div class="inventory-grid" id="carList">
      <!-- Car items will be rendered here by JavaScript -->
    </div>
  </div>

  <footer>
    <p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

  <script>
    // Pass PHP data to JS
    const allCars = <?php echo json_encode($cars_data); ?>;

    function formatPrice(price) {
      return `₹${parseFloat(price).toLocaleString('en-IN')}`;
    }

    function renderCars(carsToDisplay) {
      const carListContainer = document.getElementById("carList");
      carListContainer.innerHTML = ""; // Clear existing list

      if (carsToDisplay.length === 0) {
        carListContainer.innerHTML = "<p style='text-align: center; grid-column: 1 / -1;'>No cars found matching your criteria.</p>";
        return;
      }

      carsToDisplay.forEach(car => {
        const buyButton = `<?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?><a href="buy.php?car_id=${car.id}" class="btn" style="background-color: #27ae60; margin-top: 10px; display: block;">Buy Now</a><?php else: ?><a href="login.php" class="btn" style="background-color: #e74c3c; margin-top: 10px; display: block;">Login to Buy</a><?php endif; ?>`;
        const carCard = `
          <div class="car-card">
            <img src="${car.image}" alt="${car.year} ${car.model}">
            <h3>${car.year} ${car.model}</h3>
            <p>Type: ${car.type.charAt(0).toUpperCase() + car.type.slice(1)}</p>
            <p>${car.description || ''}</p>
            <p class="price">${formatPrice(car.price)}</p>
            ${car.mileage ? `<p>Mileage: ${car.mileage} km</p>` : ''}
            ${buyButton}
          </div>
        `;
        carListContainer.innerHTML += carCard;
      });
    }

    function filterCars() {
      const searchInput = document.getElementById("searchBox").value.toLowerCase();
      const carType = document.getElementById("carTypeFilter").value.toLowerCase();

      const filteredCars = allCars.filter(car => {
        const matchesSearch = car.model.toLowerCase().includes(searchInput) ||
                              car.year.toString().includes(searchInput) ||
                              car.type.toLowerCase().includes(searchInput);
        const matchesType = carType === "" || car.type === carType;
        return matchesSearch && matchesType;
      });

      renderCars(filteredCars);
    }

    // Initial render when the page loads
    document.addEventListener("DOMContentLoaded", () => {
      renderCars(allCars);
    });
  </script>

</body>
</html>