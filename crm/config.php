<?php
// Local hosting credentials are stored in config.local.php and are never committed.
if (!is_file(__DIR__ . '/config.local.php')) {
    header('Location: setup.php');
    exit;
}
require_once __DIR__ . '/config.local.php';

define('APP_NAME', 'Dodoma Furniture CRM');
define('BASE_URL', '/');
date_default_timezone_set('Africa/Dar_es_Salaam');

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax']);
    session_start();
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please verify the hosting database details in config.local.php.');
}
