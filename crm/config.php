<?php
// Local hosting credentials are stored in config.local.php and are never committed.
if (!is_file(__DIR__ . '/config.local.php')) {
    http_response_code(503);
    exit('CRM database configuration is missing. Contact the site administrator.');
}
require_once __DIR__ . '/config.local.php';

define('APP_NAME', 'Dodoma Furniture CRM');
define('BASE_URL', '/');
date_default_timezone_set('Africa/Dar_es_Salaam');

// Harden the session before starting it.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Do not expose database errors or credentials to visitors.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Throwable $e) {
    error_log('CRM database connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('Service temporarily unavailable. Please contact the site administrator.');
}
