<?php
require_once __DIR__.'/functions.php';
function require_login(): void { if(empty($_SESSION['user_id'])) redirect('login.php'); }
function require_admin(): void { require_login(); if(($_SESSION['role']??'')!=='admin'){http_response_code(403);exit('Access denied. Administrator access is required.');} }
csrf_check();
