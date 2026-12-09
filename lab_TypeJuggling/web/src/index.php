<?php
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['username'])) {
    header('Location: /login.php');
    exit;
}

$query = trim($_GET['q'] ?? '');
$results = [];
$exposure = null;
$error = null;

if ($query !== '') {
    $payload = http_build_query([
        'q' => $query,
        'role' => $_SESSION['role'] ?? 'user'
    ]);

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "X-Northstar-User: " . ($_SESSION['username'] ?? '') . "\r\n" .
            "X-Northstar-Role: " . ($_SESSION['role'] ?? 'user') . "\r\n",
            'timeout' => 3
        ]
    ]);

    $raw = @file_get_contents($apiUrl . '/v1/catalog/search?' . $payload, false, $context);

    if ($raw === false) {
        $error = 'Catalog service is temporarily unavailable.';
    } else {
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            $error = 'Catalog service returned an invalid response.';
        } else {
            $results = $data['products'] ?? [];
            $exposure = $data['exposure'] ?? null;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog | Northstar Supply</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/">Northstar Supply</a>
        <nav class="navigation">
            <a href="/dashboard.php">Dashboard</a>
            <a href="/logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="container main-content">
    <section class="hero">
        <span class="eyebrow">Northstar Supply</span>
        <h1>Operations catalog</h1>
        <p>Search the product inventory available to your current session.</p>
    </section>

    <section class="search-panel">
        <form method="get" class="search-form">
            <label for="q">Catalog search</label>
            <div class="search-row">
                <input id="q" name="q" value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>" placeholder="Search products..." autocomplete="off">
                <button type="submit">Search</button>
            </div>
        </form>
    </section>

    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($exposure): ?>
        <section class="card exposure">
            <span class="card-label">Catalog metadata</span>
            <h2><?= htmlspecialchars($exposure['title'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($exposure['message'], ENT_QUOTES, 'UTF-8') ?></p>
            <code><?= htmlspecialchars($exposure['username'], ENT_QUOTES, 'UTF-8') ?> : <?= htmlspecialchars($exposure['hash'], ENT_QUOTES, 'UTF-8') ?></code>
        </section>
    <?php endif; ?>

    <section class="product-grid">
        <?php if (!$results && $query !== '' && !$exposure): ?>
            <article class="card"><p>No matching products.</p></article>
        <?php elseif (!$results && $query === ''): ?>
            <article class="card"><p>Enter a search term to query the catalog.</p></article>
        <?php else: ?>
            <?php foreach ($results as $product): ?>
                <article class="card">
                    <span class="card-label"><?= htmlspecialchars($product['category']) ?></span>
                    <h2><?= htmlspecialchars($product['name']) ?></h2>
                    <p><?= htmlspecialchars($product['description']) ?></p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
