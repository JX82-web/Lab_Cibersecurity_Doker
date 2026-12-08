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
    $confirmation = $_POST['confirmation'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $username)) {
        $error = 'Username contains unsupported characters.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } elseif ($password !== $confirmation) {
        $error = 'Passwords do not match.';
    } else {
        $passwordHash = md5($password);

        $stmt = $db->prepare(
            'INSERT INTO users (username, password_hash, role)
             VALUES (?, ?, "user")'
        );

        $stmt->bind_param('ss', $username, $passwordHash);

        try {
            if ($stmt->execute()) {
                $success = 'Account created successfully. You can now sign in.';
            } else {
                $error = 'Unable to create the account.';
            }
        } catch (mysqli_sql_exception $e) {
            if ((int)$e->getCode() === 1062) {
                $error = 'That username is already registered.';
            } else {
                error_log('Registration error: ' . $e->getMessage());
                $error = 'Unable to create the account.';
            }
        } finally {
            $stmt->close();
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
        <nav class="navigation">
            <a href="/">Catalog</a>
            <a href="/login.php">Login</a>
        </nav>
    </div>
</header>
<main class="auth-main">
    <div class="auth-card">
        <span class="eyebrow">New account</span>
        <h1>Create account</h1>
        <p class="auth-intro">Create an account for the Northstar operations platform.</p>
        <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post" class="auth-form">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" autocomplete="username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            <label for="confirmation">Confirm password</label>
            <input type="password" id="confirmation" name="confirmation" autocomplete="new-password" required>
            <button type="submit">Create account</button>
        </form>
        <p class="auth-footer">Already registered? <a href="/login.php">Sign in</a></p>
    </div>
</main>
</body>
</html>
