<?php
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['username'])) {
    header('Location: /login.php');
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'] ?? 'user';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Northstar Supply</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/">Northstar Supply</a>
        <nav class="navigation"><a href="/">Catalog</a><a href="/logout.php">Logout</a></nav>
    </div>
</header>
<main class="container main-content">
    <section class="hero">
        <span class="eyebrow">Authenticated session</span>
        <h1>Welcome, <?= htmlspecialchars($username) ?></h1>
        <p>Role: <?= htmlspecialchars($role) ?></p>
    </section>
    <section class="grid">
        <article class="card">
            <span class="card-label">Session</span>
            <h2>Operations dashboard</h2>
            <p>Your current role is <strong><?= htmlspecialchars($role) ?></strong>.</p>
            <a class="button-link" href="/">Open catalog</a>
        </article>
        <?php if ($role === 'admin'): ?>
        <article class="card">
            <span class="card-label">Administration</span>
            <h2>Administrative access</h2>
            <p>Additional catalog metadata is available to this session.</p>
            <a class="button-link" href="/">Review catalog</a>
        </article>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
