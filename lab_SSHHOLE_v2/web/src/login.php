<?php
session_start();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $u=$_POST['username']??'';
    $p=$_POST['password']??'';
    if ($u==='user' && $p==='welcome1') {
        $_SESSION['user']=$u;
        header('Location: dashboard.php'); exit;
    }
    $error='Invalid credentials';
}
?><!doctype html><html><body><h1>Login</h1>
<?php if(isset($error)) echo "<p>$error</p>"; ?>
<form method="post"><input name="username"><input name="password" type="password"><button>Login</button></form>
<p><a href="index.php">Home</a></p></body></html>
