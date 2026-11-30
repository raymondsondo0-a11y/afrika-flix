<?php
// Update these four values after creating the database in InfinityFree/phpMyAdmin.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dodoma_furniture_crm');

define('APP_NAME', 'Dodoma Furniture CRM');
define('BASE_URL', '/'); // CRM is intended to run at https://maestroy.kesug.com/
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
    exit('Database connection failed. Check the database settings in config.php.');
}
