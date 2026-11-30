<?php
declare(strict_types=1);

// Public homepage: send every visitor straight to the CRM login page.
header('Location: login.php', true, 302);
exit;
