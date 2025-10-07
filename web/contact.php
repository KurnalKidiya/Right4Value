<?php
session_start();
require_once 'config.php'; // DB connection file

$success_message = "";
$error_message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name && $email && $subject && $message) {
        // Prepare insert query
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $success_message = "✅ Your message has been sent successfully!";
        } else {
            $error_message = "❌ Error saving your message. Please try again.";
        }

        $stmt->close();
    } else {
        $error_message = "❌ All fields are required.";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Right4Value Car Dealership</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Styling (same as before) */
    .contact-info {text-align: center;margin-bottom: 30px;background-color: #f4f7f6;padding: 20px;border-radius: 10px;box-shadow: 0 2px 8px rgba(0,0,0,0.08);max-width: 700px;margin-left: auto;margin-right: auto;}
    .contact-form-container {max-width: 600px;margin: 20px auto;padding: 30px;background-color: #ffffff;border-radius: 10px;box-shadow: 0 4px 15px rgba(0,0,0,0.1);}
    .contact-form-container h2 {text-align: center;margin-bottom: 25px;color: #2c3e50;}
    label {display:block;margin-top:15px;font-weight:bold;color:#555;}
    input, textarea {width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:5px;}
    input:focus, textarea:focus {border-color:#3498db;outline:none;}
    button {margin-top:20px;width:100%;padding:12px;background:#3498db;color:#fff;border:none;border-radius:5px;font-size:1.1em;cursor:pointer;}
    .message-box {text-align:center;margin-top:20px;padding:10px;border-radius:6px;font-weight:bold;}
    .success {background:#d4edda;color:#155724;}
    .error {background:#f8d7da;color:#721c24;}
  </style>
</head>
<body>

  <nav>
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="inventory.php">Inventory</a>
    <a href="contact.php">Contact Us</a>
    <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
        <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['fullname']); ?>)</a>
    <?php else: ?>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    <?php endif; ?>
  </nav>

  <div class="container">
    <h1 class="section-title">Contact Our Team</h1>

    <div class="contact-info">
      <p><strong>Phone:</strong> +91 261-9952714</p>
      <p><strong>Email:</strong> info@right4value.com</p>
      <p><strong>Address:</strong> 123 Main Street, Auto City, Surat, India</p>
      <p><strong>Business Hours:</strong> Mon-Sat: 9:00 AM - 7:00 PM</p>
    </div>

    <div class="contact-form-container">
      <h2>Send us a message</h2>

      <?php if ($success_message): ?>
        <div class="message-box success"><?php echo $success_message; ?></div>
      <?php elseif ($error_message): ?>
        <div class="message-box error"><?php echo $error_message; ?></div>
      <?php endif; ?>

      <form method="POST" action="contact.php">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Your full name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="your.email@example.com" required>

        <label for="subject">Subject:</label>
        <input type="text" id="subject" name="subject" placeholder="Regarding your inquiry" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="6" placeholder="Your message here..." required></textarea>

        <button type="submit">Send Message</button>
      </form>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Right4Value Car Dealership. All rights reserved.</p>
  </footer>

</body>
</html>
