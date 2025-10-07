<?php
session_start();
$_SESSION = array(); // Unset all of the session variables
session_destroy(); // Destroy the session
header("Location: index.php"); // Redirect to homepage
exit;
?>