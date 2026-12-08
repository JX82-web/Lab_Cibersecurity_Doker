<?php
require_once __DIR__ . '/config.php';

$path = $_GET['path'] ?? '/v1/health';
$allowed = ['/v1/health', '/v1/products'];
if (!in_array($path, $allowed, true)) {
    http_response_code(404);
    exit('Not found');
}

$url = rtrim($apiUrl, '/') . $path;
$response = @file_get_contents($url);
if ($response === false) {
    http_response_code(502);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => 'API unavailable']);
    exit;
}

header('Content-Type: application/json');
echo $response;
