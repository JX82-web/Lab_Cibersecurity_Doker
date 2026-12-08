<?php
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

$rows = [];
$result = $db->query('SELECT username, password_hash, role FROM users ORDER BY id');
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Northstar Supply</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="site-header"><div class="container header-inner"><a class="brand" href="/">Northstar Supply</a><nav class="navigation"><a href="/dashboard.php">Dashboard</a><a href="/logout.php">Logout</a></nav></div></header>
<main class="container main-content">
    <section class="hero"><span class="eyebrow">Legacy administration</span><h1>Account inventory</h1><p>Credential records retained for compatibility with the legacy service stack.</p></section>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Username</th><th>Password hash</th><th>Role</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><code><?= htmlspecialchars($row['password_hash']) ?></code></td>
                    <td><?= htmlspecialchars($row['role']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
