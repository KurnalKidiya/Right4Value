<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQ - Car Dealership</title>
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
      text-align: center;
    }

    .faq {
      max-width: 600px;
      margin: 0 auto;
    }

    .question {
      background-color: #fff;
      padding: 15px;
      border: 1px solid #ccc;
      margin-top: 10px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      position: relative;
    }

    .answer {
      background-color: #f9f9f9;
      border-left: 4px solid #0077cc;
      padding: 10px 15px;
      display: none;
      border-radius: 0 0 8px 8px;
    }

    .active .answer {
      display: block;
    }

    .arrow {
      position: absolute;
      right: 15px;
      top: 18px;
      font-size: 14px;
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

  <h1>Frequently Asked Questions</h1>

  <div class="faq">
    <div class="question" onclick="toggleAnswer(this)">
      Q: Do you offer financing?
      <span class="arrow">▼</span>
    </div>
    <div class="answer">Yes, we provide financing options tailored to your budget and credit history.</div>

    <div class="question" onclick="toggleAnswer(this)">
      Q: Do you sell used cars?
      <span class="arrow">▼</span>
    </div>
    <div class="answer">Yes, we have a wide selection of thoroughly inspected pre-owned vehicles.</div>

    <div class="question" onclick="toggleAnswer(this)">
      Q: Can I book a test drive online?
      <span class="arrow">▼</span>
    </div>
    <div class="answer">Absolutely! Use our contact or inventory pages to schedule a test drive at your convenience.</div>

    <div class="question" onclick="toggleAnswer(this)">
      Q: Do your vehicles come with warranty?
      <span class="arrow">▼</span>
    </div>
    <div class="answer">Yes, all our new and certified pre-owned vehicles include warranty options.</div>
  </div>

  <script>
    function toggleAnswer(element) {
      const answer = element.nextElementSibling;
      const isActive = answer.style.display === "block";

      // Close all open answers
      document.querySelectorAll(".answer").forEach(a => a.style.display = "none");
      document.querySelectorAll(".arrow").forEach(arrow => arrow.textContent = "▼");

      // Toggle current
      if (!isActive) {
        answer.style.display = "block";
        element.querySelector(".arrow").textContent = "▲";
      }
    }
  </script>

</body>
</html>
