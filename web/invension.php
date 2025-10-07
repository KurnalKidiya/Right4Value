<?php
session_start();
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
    const allCars = [
      { id: 1, year: 2025, model: "Sedan X", type: "sedan", price: 2500000, image: "images/sedan.jpg", status: "new" },
      { id: 2, year: 2024, model: "SUV Pro", type: "suv", price: 3000000, image: "images/suv.jpg", status: "new" },
      { id: 3, year: 2023, model: "Hatchback Z", type: "hatchback", price: 1800000, image: "images/hatchback.jpg", status: "used" },
      { id: 4, year: 2022, model: "Coupe Sport", type: "coupe", price: 2850000, image: "images/coupe.jpg", status: "used" },
      { id: 5, year: 2023, model: "Crossover Y", type: "crossover", price: 2175000, image: "images/crossover.jpg", status: "new" },
      { id: 6, year: 2022, model: "Sedan W", type: "sedan", price: 1500000, image: "images/sedan-used.jpg", status: "used" },
      { id: 7, year: 2021, model: "SUV M", type: "suv", price: 2000000, image: "images/suv-used.jpg", status: "used" },
      { id: 8, year: 2020, model: "Hatchback V", type: "hatchback", price: 1200000, image: "images/hatchback-used.jpg", status: "used" },
      { id: 9, year: 2024, model: "Mini Cooper", type: "hatchback", price: 3500000, image: "images/minicooper.jpg", status: "new" }
    ];

    function formatPrice(price) {
      return `₹${price.toLocaleString('en-IN')}`;
    }

    function renderCars(carsToDisplay) {
      const carListContainer = document.getElementById("carList");
      carListContainer.innerHTML = ""; // Clear existing list

      if (carsToDisplay.length === 0) {
        carListContainer.innerHTML = "<p style='text-align: center; grid-column: 1 / -1;'>No cars found matching your criteria.</p>";
        return;
      }

      carsToDisplay.forEach(car => {
        const carCard = `
          <div class="car-card">
            <img src="${car.image}" alt="${car.year} ${car.model}">
            <h3>${car.year} ${car.model}</h3>
            <p>Type: ${car.type.charAt(0).toUpperCase() + car.type.slice(1)}</p>
            <p class="price">${formatPrice(car.price)}</p>
            <a href="${car.status === 'new' ? 'newcar.php' : 'usedcar.php'}" class="btn">View Details</a>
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