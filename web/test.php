<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Testimonials - Car Dealership</title>
  <style>
    body {
      background-color: #5779ad;
      font-family: Arial, sans-serif;
      padding: 20px;
      color: #333;
    }

    nav {
      background-color: #e6e6e6;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 20px;
    }

    nav a {
      text-decoration: none;
      margin: 0 10px;
      color: #0077cc;
      font-weight: bold;
    }

    nav a:hover {
      color: #004c99;
    }

    h1 {
      color: #003366;
    }

    .testimonial-box {
      background-color: #ffffff;
      border: 1px solid #ccc;
      padding: 20px;
      border-radius: 10px;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: all 0.3s ease-in-out;
    }

    .testimonial-text {
      font-size: 18px;
      font-style: italic;
      margin-bottom: 10px;
    }

    .testimonial-author {
      text-align: right;
      font-weight: bold;
      color: #444;
    }

    .controls {
      text-align: center;
      margin-top: 15px;
    }

    .controls button {
      margin: 0 5px;
      padding: 8px 12px;
      background-color: #0077cc;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .controls button:hover {
      background-color: #005fa3;
    }
  </style>
</head>
<body>

  <nav>
    <a href="1index.html">Home</a> |
    <a href="2about.html">About Us</a> |
    <a href="3invension.html">Inventory</a> |
    <a href="4newcar.html">New Cars</a> |
    <a href="5usedcar.html">Used Cars</a> |
    <a href="6services.html">Services</a> |
    <a href="7financing.html">Financing</a> |
    <a href="8test.html">Testimonials</a> |
    <a href="9contact.html">Contact Us</a> |
    <a href="10facts.html">FAQ</a>
  </nav>

  <h1 style="text-align: center;">Customer Testimonials</h1>

  <div class="testimonial-box" id="testimonial">
    <p class="testimonial-text" id="text">"Great service and excellent cars!"</p>
    <p class="testimonial-author" id="author">- Rohan Jani</p>
  </div>

  <div class="controls">
    <button onclick="prevTestimonial()">⟨ Prev</button>
    <button onclick="nextTestimonial()">Next ⟩</button>
  </div>

  <script>
    const testimonials = [
      { text: "Great service and excellent cars!", author: "Rohan Jani" },
      { text: "Highly recommended dealership.", author: "Nishant Khatri" },
      { text: "Very friendly staff and smooth process.", author: "Ayesha Mehta" },
      { text: "Best car buying experience I've had!", author: "Rahul Desai" }
    ];

    let index = 0;

    function showTestimonial(i) {
      document.getElementById('text').innerText = `"${testimonials[i].text}"`;
      document.getElementById('author').innerText = `- ${testimonials[i].author}`;
    }

    function nextTestimonial() {
      index = (index + 1) % testimonials.length;
      showTestimonial(index);
    }

    function prevTestimonial() {
      index = (index - 1 + testimonials.length) % testimonials.length;
      showTestimonial(index);
    }

    // Auto rotate every 5 seconds
    setInterval(nextTestimonial, 5000);
  </script>

</body>
</html>
