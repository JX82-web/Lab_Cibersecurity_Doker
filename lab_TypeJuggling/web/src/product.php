<?php
require_once __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare('SELECT id, name, description, category FROM products WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    http_response_code(404);
    echo 'Product not found';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> | Northstar Supply</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="site-header"><div class="container header-inner"><a class="brand" href="/">Northstar Supply</a><nav class="navigation"><a href="/">Catalog</a><?php if (isset($_SESSION['username'])): ?><a href="/dashboard.php">Dashboard</a><?php else: ?><a href="/login.php">Login</a><?php endif; ?></nav></div></header>
<main class="container main-content">
    <article class="card single-card">
        <span class="card-label"><?= htmlspecialchars($product['category']) ?></span>
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p><?= htmlspecialchars($product['description']) ?></p>
    </article>
</main>
</body>
</html>
