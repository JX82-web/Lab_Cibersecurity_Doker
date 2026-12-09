<?php
require_once __DIR__ . '/config.php';

if (isset($_SESSION['username'])) {
    header('Location: /dashboard.php');
    exit;
}

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[a-zA-Z0-9_]{3,32}$/', $username)) {
        $error = 'Username must be 3-32 characters and contain only letters, numbers, and underscores.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, 'user')");
            $hash = md5($password);
            $stmt->bind_param('ss', $username, $hash);
            $stmt->execute();
            $stmt->close();
            $success = 'Account created. You can now sign in.';
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $error = 'That username is already registered.';
            } else {
                $error = 'Registration failed.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Northstar Supply</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/">Northstar Supply</a>
        <nav class="navigation"><a href="/login.php">Sign in</a></nav>
    </div>
</header>
<main class="auth-main">
    <div class="auth-card">
        <span class="eyebrow">New account</span>
        <h1>Register</h1>
        <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post" class="auth-form">
            <label for="username">Username</label>
            <input id="username" name="username" autocomplete="username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            <button type="submit">Create account</button>
        </form>
    </div>
</main>
</body>
</html>
