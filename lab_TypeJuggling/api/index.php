<?php

$host = getenv('DB_HOST') ?: '127.0.0.1';
$user = getenv('DB_USER') ?: 'tj_app';
$pass = getenv('DB_PASS') ?: 'change_me_dev';
$name = getenv('DB_NAME') ?: 'typejuggling';

$db = new mysqli($host, $user, $pass, $name);
if ($db->connect_error) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => 'database unavailable']);
    exit;
}

header('Content-Type: application/json');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if ($path === '/v1/health') {
    echo json_encode(['ok' => true, 'service' => 'northstar-api']);
    exit;
}

if ($path === '/v1/products') {
    $items = [];
    $result = $db->query('SELECT id, name, description, category FROM products ORDER BY id');
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    echo json_encode(['ok' => true, 'products' => $items]);
    exit;
}

http_response_code(404);
echo json_encode(['ok' => false, 'error' => 'not found']);
