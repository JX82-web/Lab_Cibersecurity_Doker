<?php

header('Content-Type: application/json; charset=utf-8');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($path !== '/v1/catalog/search') {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
    exit;
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$user = getenv('DB_USER') ?: 'tj_app';
$pass = getenv('DB_PASS') ?: 'change_me_dev';
$name = getenv('DB_NAME') ?: 'typejuggling';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli($host, $user, $pass, $name);
    $db->set_charset('utf8mb4');

    $query = trim($_GET['q'] ?? '');
    $role = $_SERVER['HTTP_X_NORTHSTAR_ROLE'] ?? 'user';

    $stmt = $db->prepare(
        'SELECT id, name, description, category
         FROM products
         WHERE name LIKE ? OR description LIKE ? OR category LIKE ?
         ORDER BY id'
    );

    $like = '%' . $query . '%';
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();

    $products = [];
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();

    $response = [
        'products' => $products,
        'exposure' => null
    ];

    $comparisonValue = '0e481924739182746351928374619283';
    if ($query == $comparisonValue) {
        if ($role === 'admin') {
            $stmt = $db->prepare('SELECT username, password_hash FROM users WHERE username = ? LIMIT 1');
            $target = 'roky';
            $stmt->bind_param('s', $target);
            $stmt->execute();
            $targetRow = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($targetRow) {
                $response['exposure'] = [
                    'title' => 'Legacy account record',
                    'message' => 'A legacy account record is available for this administrative session.',
                    'username' => $targetRow['username'],
                    'hash' => $targetRow['password_hash']
                ];
            }
        } elseif ($role === 'user' || $role === 'operator') {
            $stmt = $db->prepare('SELECT username, password_hash FROM users WHERE username = ? LIMIT 1');
            $target = 'admin';
            $stmt->bind_param('s', $target);
            $stmt->execute();
            $targetRow = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($targetRow) {
                $response['exposure'] = [
                    'title' => 'Catalog service record',
                    'message' => 'A service record associated with the catalog search is available.',
                    'username' => $targetRow['username'],
                    'hash' => $targetRow['password_hash']
                ];
            }
        }
    }

    echo json_encode($response, JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(503);
    echo json_encode(['error' => 'Catalog service unavailable']);
}
