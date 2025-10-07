<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Testimonials - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Specific styles for testimonials.php to override/add to style.css */
    .testimonial-section {
      max-width: 900px;
      margin: 20px auto;
      padding: 20px;
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    .testimonial-box {
      background-color: #f4f7f6;
      border: 1px solid #ddd;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      min-height: 150px; /* Ensure consistent height */
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .testimonial-text {
      font-size: 1.4em;
      font-style: italic;
      margin-bottom: 20px;
      color: #555;
      line-height: 1.6;
    }
    .testimonial-author {
      font-weight: bold;
      color: #2c3e50;
      font-size: 1.1em;
      margin-top: 10px;
    }
    .controls {
      margin-top: 30px;
      display: flex;
      justify-content: center;
      gap: 15px;
    }
    .controls button {
      padding: 10px 20px;
      background-color: #3498db;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1em;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .controls button:hover {
      background-color: #2980b9;
      transform: translateY(-2px);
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

  <div class="container testimonial-section">
    <h1 class="section-title">What Our Customers Say</h1>

    <div class="testimonial-box" id="testimonial">
      <p class="testimonial-text" id="text">"Great service and excellent cars! The staff was incredibly helpful and made the entire buying process a breeze. Highly recommend Right4Value!"</p>
      <p class="testimonial-author" id="author">- Rohan Jani</p>
    </div>

    <div class="controls">
      <button onclick="prevTestimonial()">⟨ Prev</button>
      <button onclick="nextTestimonial()">Next ⟩</button>
    </div>
  </div>

  <footer>
    <p>&copy; 2024 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

  <script>
    const testimonials = [
      { text: "Great service and excellent cars! The staff was incredibly helpful and made the entire buying process a breeze. Highly recommend Right4Value!", author: "Rohan Jani" },
      { text: "Highly recommended dealership. I found the perfect car for my family, and the financing options were very flexible. A truly transparent experience.", author: "Nishant Khatri" },
      { text: "Very friendly staff and smooth process from start to finish. They answered all my questions patiently and I never felt pressured. Fantastic!", author: "Ayesha Mehta" },
      { text: "Best car buying experience I've had! The quality of used cars is top-notch, and their after-sales service is exceptional.", author: "Rahul Desai" },
      { text: "Right4Value truly lives up to its name. Got a great deal on my new SUV and the team went above and beyond to ensure my satisfaction.", author: "Priya Sharma" }
    ];

    let currentIndex = 0;

    function showTestimonial(index) {
      document.getElementById('text').innerText = `"${testimonials[index].text}"`;
      document.getElementById('author').innerText = `- ${testimonials[index].author}`;
    }

    function nextTestimonial() {
      currentIndex = (currentIndex + 1) % testimonials.length;
      showTestimonial(currentIndex);
    }

    function prevTestimonial() {
      currentIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
      showTestimonial(currentIndex);
    }

    // Initial display
    document.addEventListener('DOMContentLoaded', () => {
        showTestimonial(currentIndex);
        // Auto rotate every 5 seconds
        setInterval(nextTestimonial, 5000);
    });
  </script>

</body>
</html>