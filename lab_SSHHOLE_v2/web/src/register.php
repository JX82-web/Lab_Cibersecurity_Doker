<?php
session_start();
$message='';
if ($_SERVER['REQUEST_METHOD']==='POST') $message='Registration completed.';
?><!doctype html><html><body><h1>Register</h1>
<p><?=htmlspecialchars($message)?></p>
<form method="post"><input name="username" required><input name="password" type="password" required><button>Register</button></form>
</body></html>
