<?php
session_start();
require_once 'config.php'; // Include database connection

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    //  Server-side validation
    if (empty($fullname) || empty($email) || empty($password) || empty($confirmPassword)) {
        $message = "All fields are required!";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
        $message_type = "error";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match!";
        $message_type = "error";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters long!";
        $message_type = "error";
    } else {
        //  Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Email already registered!";
            $message_type = "error";
        } else {
            // Hash password before storing
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user into database
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $fullname, $email, $hashedPassword);

            if ($stmt->execute()) {
                
    
    $file = fopen("registrations.txt", "a"); // 'a' means append mode
    $content = "Full Name: $fullname | Email: $email | Registered on: " . date("Y-m-d H:i:s") . "\n";
    fwrite($file, $content);
    fclose($file);

    $message = "✅ Registration successful! Redirecting to login page...";
    $message_type = "success";

    header("Refresh: 2; url=login.php");
    exit();

            } else {
                $message = " Database error: " . $stmt->error;
                $message_type = "error";
            }
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>User Registration - Right4Value</title>
<link rel="stylesheet" href="style.css">
<style>
    body {
        background: #e0e7e9;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .form-container {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 450px;
        box-sizing: border-box;
    }
    .form-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #2c3e50;
    }
    .form-group { margin-bottom: 15px; }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #555;
    }
    .form-group input {
        width: calc(100% - 20px);
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 1em;
    }
    .form-group input:focus {
        border-color: #3498db;
        outline: none;
    }
    .btn {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        font-size: 1.1em;
        background: #3498db;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    .btn:hover { background: #2980b9; }
    .message {
        padding: 10px;
        margin-top: 15px;
        border-radius: 5px;
        text-align: center;
        font-weight: bold;
    }
    .message.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .message.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>
</head>
<body>
<div class="form-container">
    <h2>Register for Right4Value</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="POST" onsubmit="return validateRegistrationForm()">
        <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" name="fullname" id="fullname" required />
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required />
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" minlength="6" required />
        </div>

        <div class="form-group">
            <label for="confirmPassword">Confirm Password</label>
            <input type="password" name="confirmPassword" id="confirmPassword" minlength="6" required />
        </div>

        <button type="submit" class="btn">Register</button>
        <p style="text-align: center; margin-top: 20px;">Already have an account? <a href="login.php">Login here</a></p>
    </form>
</div>

<script>
function validateRegistrationForm() {
    const fullname = document.getElementById('fullname').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (fullname === '' || email === '' || password === '' || confirmPassword === '') {
        alert('All fields are required!');
        return false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address.');
        return false;
    }

    if (password.length < 6) {
        alert('Password must be at least 6 characters long.');
        return false;
    }

    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return false;
    }

    return true;
}
</script>
</body>
</html>
