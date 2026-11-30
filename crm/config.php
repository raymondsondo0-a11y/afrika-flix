<?php
// Private database credentials are created by setup.php and excluded from Git deployments.
$localConfig = __DIR__ . '/config.local.php';
if (!is_file($localConfig)) {
    header('Location: setup.php', true, 302);
    exit;
}
require_once $localConfig;

define('APP_NAME', 'Dodoma Furniture CRM');
define('BASE_URL', '/');
date_default_timezone_set('Africa/Dar_es_Salaam');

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

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Throwable $e) {
    error_log('CRM database connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('Database connection failed. Check the saved settings in setup.php or contact the administrator.');
}
