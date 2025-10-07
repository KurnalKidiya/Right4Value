<?php
session_start();
require_once 'config.php'; // Include database connection

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Email and password are required!";
        $message_type = "error";
    } else {
        //  Special case: Admin login (hardcoded)
        if ($email === "admin@gmail.com" && $password === "Admin@123") {
            $_SESSION['loggedin'] = true;
            $_SESSION['is_admin'] = true;
            $_SESSION['fullname'] = "Administrator";
            $_SESSION['email'] = "admin@gmail.com";

            $message = "Admin login successful! Redirecting to dashboard...";
            $message_type = "success";
            header("Refresh: 2; url=admin_dashboard.php");
            exit();
        }

        //  Normal user login (from database)
        $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id, $fullname, $hashed_password);
        $stmt->fetch();

        if ($stmt->num_rows > 0 && password_verify($password, $hashed_password)) {
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $id;
            $_SESSION['fullname'] = $fullname;
            $_SESSION['email'] = $email;
            $_SESSION['is_admin'] = false;

            $message = "Login successful! Redirecting to homepage...";
            $message_type = "success";
            header("Refresh: 2; url=index.php");
            exit();
        } else {
            $message = "Invalid email or password.";
            $message_type = "error";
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
<title>User Login - Right4Value</title>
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
    .message.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .message.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
</style>
</head>
<body>
<div class="form-container">
    <h2>Login to Right4Value</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST" onsubmit="return validateLoginForm()">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required />
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required />
        </div>

        <button type="submit" class="btn">Login</button>
        <p style="text-align: center; margin-top: 20px;">Don't have an account? <a href="register.php">Register here</a></p>
    </form>
</div>

<script>
    function validateLoginForm() {
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;

        if (email === '' || password === '') {
            alert('Email and password are required!');
            return false;
        }
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert('Please enter a valid email address.');
            return false;
        }
        return true;
    }
</script>
</body>
</html>
