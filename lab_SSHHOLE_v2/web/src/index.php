<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html><html><head><title>Northstar Portal</title></head>
<body><h1>Northstar Portal</h1>
<p><a href="login.php">Login</a> | <a href="register.php">Register</a></p></body></html>
