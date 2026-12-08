<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$user = getenv('DB_USER') ?: 'tj_app';
$pass = getenv('DB_PASS') ?: 'change_me_dev';
$name = getenv('DB_NAME') ?: 'typejuggling';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db = new mysqli($host, $user, $pass, $name);
$db->set_charset('utf8mb4');

$apiUrl = getenv('API_URL') ?: 'http://127.0.0.1:8080';
