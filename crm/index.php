<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

// The website homepage always opens the CRM sign-in page.
// login.php will send an already-authenticated user to the dashboard.
header('Location: login.php', true, 302);
exit;
