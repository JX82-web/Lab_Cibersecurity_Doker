<?php
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['username']) || empty($_SESSION['extended_profile'])) {
    http_response_code(403);
    exit('Extended service metadata required.');
}

$file = __DIR__ . '/downloads/northstar-migration.zip';
if (!is_file($file)) {
    http_response_code(404);
    exit('Export unavailable.');
}

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="northstar-migration.zip"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
