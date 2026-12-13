<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
?><!doctype html><html><body><h1>Dashboard</h1><p>Welcome <?=htmlspecialchars($_SESSION['user'])?></p><p><a href="logout.php">Logout</a></p></body></html>
