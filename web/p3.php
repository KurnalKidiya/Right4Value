 <?php
// Database connection
$servername = "localhost";
$username = "root"; // default in XAMPP
$password = "";     // default is empty
$dbname = "cars";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmPassword = $_POST['confirmPassword'];

// Check if passwords match
if ($password !== $confirmPassword) {
  die("Passwords do not match! <a href='register.html'>Go Back</a>");
}

// Hash password before storing (security best practice)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert into database
$sql = "INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $fullname, $email, $hashedPassword);

if ($stmt->execute()) {
  echo "<h2>Registration successful!</h2>";
  echo "<a href='register.html'>Go Back</a>";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

 
 
 
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #0a374889;
      display: flex;
      justify-content: center;
      padding-top: 40px;
    }

    .form-container {
      background: rgb(236, 239, 247);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .error {
      color: red;
      font-size: 0.9em;
      margin-top: 5px;
      display: none;
    }

    button {
      margin-top: 20px;
      padding: 12px;
      background-color: #007bff;
      color: white;
      border: none;
      width: 100%;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #0056b3;
    }

    .success {
      color: green;
      text-align: center;
      margin-top: 15px;
    }

    /* Success Popup Styles */
    #successPopup {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(0,0,0,0.5);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
    }

    #successPopup .popup-content {
      background-color: white;
      padding: 30px;
      border-radius: 8px;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    #successPopup button {
      padding: 10px 20px;
      margin-top: 15px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    #successPopup button:hover {
      background-color: #1e7e34;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>User Registration</h2>
    <form id="registrationForm" novalidate>
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="fullname" required />
      <div class="error" id="nameError">Please enter your full name</div>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required />
      <div class="error" id="emailError">Please enter a valid email address</div>

      <label for="password">Password</label>
      <input type="password" id="password" name="password" minlength="6" required />
      <div class="error" id="passwordError">Password must be at least 6 characters</div>

      <label for="confirmPassword">Confirm Password</label>
      <input type="password" id="confirmPassword" name="confirmPassword" minlength="6" required />
      <div class="error" id="confirmPasswordError">Passwords do not match</div>

      <button type="submit">Register</button>
      <div class="success" id="successMsg"></div>
    </form>
  </div>

  <!-- Success Popup -->
  <div id="successPopup">
    <div class="popup-content">
      <h3>Registration Successful!</h3>
      <p>You have been registered successfully.</p>
      <button onclick="closePopup()">OK</button>
    </div>
  </div>

  <script>
    const form = document.getElementById('registrationForm');

    form.addEventListener('submit', function(e) {
      e.preventDefault();

      let isValid = true;
      document.querySelectorAll('.error').forEach(el => el.style.display = 'none');
      document.getElementById('successMsg').textContent = '';

      const name = document.getElementById('fullname');
      const email = document.getElementById('email');
      const password = document.getElementById('password');
      const confirmPassword = document.getElementById('confirmPassword');

      if (name.value.trim() === '') {
        document.getElementById('nameError').style.display = 'block';
        isValid = false;
      }

      if (!email.value.match(/^[^@\s]+@[^@\s]+\.[^@\s]+$/)) {
        document.getElementById('emailError').style.display = 'block';
        isValid = false;
      }

      if (password.value.length < 6) {
        document.getElementById('passwordError').style.display = 'block';
        isValid = false;
      }

      if (confirmPassword.value !== password.value) {
        document.getElementById('confirmPasswordError').style.display = 'block';
        alert('Passwords do not match!');
        isValid = false;
      }

      if (isValid) {
        form.reset();
        document.getElementById('successPopup').style.display = 'flex';
      }
    });

    function closePopup() {
      document.getElementById('successPopup').style.display = 'none';
    }
  </script>
</body>
</html>