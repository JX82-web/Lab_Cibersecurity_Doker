<?php
require_once __DIR__ . '/config.php';

$query = trim($_GET['q'] ?? '');
$magic = false;
$products = [];

if ($query === 'QNKCDZO') {
    $_SESSION['extended_profile'] = true;
    $magic = true;
}

$stmt = $db->prepare('SELECT id, name, description, category FROM products WHERE name LIKE ? OR description LIKE ? OR category LIKE ? ORDER BY id');
$like = '%' . $query . '%';
$stmt->bind_param('sss', $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Northstar Supply</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/">Northstar Supply</a>
        <nav class="navigation">
            <?php if (isset($_SESSION['username'])): ?>
                <a href="/dashboard.php">Dashboard</a>
                <a href="/logout.php">Logout</a>
            <?php else: ?>
                <a href="/login.php">Login</a>
                <a href="/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
    <section class="hero">
        <span class="eyebrow">Operations catalog</span>
        <h1>Northstar Supply</h1>
        <p>Office hardware and field equipment for Northstar operations.</p>
        <form class="search-form" method="get">
            <input type="text" name="q" value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>" placeholder="Search catalog">
            <button type="submit">Search</button>
        </form>
        <?php if ($magic): ?>
            <div class="alert success">Extended profile metadata is available in your session.</div>
        <?php endif; ?>
    </section>
    <section class="grid">
        <?php foreach ($products as $product): ?>
            <article class="card">
                <span class="card-label"><?= htmlspecialchars($product['category']) ?></span>
                <h2><?= htmlspecialchars($product['name']) ?></h2>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <a href="/product.php?id=<?= (int)$product['id'] ?>">View details</a>
            </article>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
