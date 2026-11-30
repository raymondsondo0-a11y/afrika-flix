<?php
// First-run installer. It stores credentials locally and creates the database tables.
// Use a session-bound CSRF token to prevent remote first-run installation attempts.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax']);
    session_start();
}
$installed = is_file(__DIR__ . '/config.local.php');
if ($installed && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['setup_csrf'])) $_SESSION['setup_csrf'] = bin2hex(random_bytes(32));
$error = '';
$success = '';

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$installed) {
    if (!hash_equals($_SESSION['setup_csrf'] ?? '', $_POST['setup_csrf'] ?? '')) {
        http_response_code(419);
        exit('Invalid setup request. Refresh the page and try again.');
    }
    $host = trim($_POST['db_host'] ?? '');
    $name = trim($_POST['db_name'] ?? '');
    $user = trim($_POST['db_user'] ?? '');
    $pass = (string)($_POST['db_pass'] ?? '');
    $adminName = trim($_POST['admin_name'] ?? 'System Administrator');
    $adminUser = trim($_POST['admin_user'] ?? 'admin');
    $adminPass = (string)($_POST['admin_pass'] ?? '');

    if (!$host || !$name || !$user || !$adminName || !$adminUser || strlen($adminPass) < 8) {
        $error = 'Complete all required fields. The administrator password must contain at least 8 characters.';
    } else {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $db = new mysqli($host, $user, $pass, $name);
            $db->set_charset('utf8mb4');

            $queries = [
                "CREATE TABLE IF NOT EXISTS users (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    full_name VARCHAR(150) NOT NULL,
                    username VARCHAR(60) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    role ENUM('admin','staff') NOT NULL DEFAULT 'staff'
                ) ENGINE=InnoDB",
                "CREATE TABLE IF NOT EXISTS customers (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    full_name VARCHAR(150) NOT NULL,
                    phone VARCHAR(30) NOT NULL,
                    whatsapp VARCHAR(30) DEFAULT NULL,
                    location VARCHAR(100) NOT NULL,
                    notes TEXT DEFAULT NULL,
                    segment VARCHAR(30) NOT NULL DEFAULT 'New',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_customer_name(full_name), INDEX idx_customer_phone(phone),
                    INDEX idx_customer_segment(segment), INDEX idx_customer_location(location)
                ) ENGINE=InnoDB",
                "CREATE TABLE IF NOT EXISTS purchases (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    customer_id INT UNSIGNED NOT NULL,
                    product_category VARCHAR(80) NOT NULL,
                    product_name VARCHAR(150) NOT NULL,
                    price DECIMAL(15,2) NOT NULL,
                    payment_method ENUM('Cash','Mobile Money','Bank') NOT NULL,
                    purchase_date DATE NOT NULL,
                    INDEX idx_purchase_customer(customer_id), INDEX idx_purchase_date(purchase_date),
                    INDEX idx_purchase_category(product_category),
                    CONSTRAINT fk_purchase_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE
                ) ENGINE=InnoDB",
                "CREATE TABLE IF NOT EXISTS followups (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    customer_id INT UNSIGNED NOT NULL,
                    message TEXT NOT NULL,
                    followup_date DATE NOT NULL,
                    status ENUM('Pending','Done') NOT NULL DEFAULT 'Pending',
                    INDEX idx_followup_customer(customer_id), INDEX idx_followup_date(followup_date),
                    INDEX idx_followup_status(status),
                    CONSTRAINT fk_followup_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE
                ) ENGINE=InnoDB"
            ];
            foreach ($queries as $sql) { $db->query($sql); }

            $check = $db->prepare('SELECT id FROM users WHERE username=? LIMIT 1');
            $check->bind_param('s', $adminUser);
            $check->execute();
            if (!$check->get_result()->fetch_assoc()) {
                $hash = password_hash($adminPass, PASSWORD_DEFAULT);
                $role = 'admin';
                $insert = $db->prepare('INSERT INTO users(full_name,username,password,role) VALUES(?,?,?,?)');
                $insert->bind_param('ssss', $adminName, $adminUser, $hash, $role);
                $insert->execute();
            }

            $localConfig = "<?php\n// Private database credentials for this hosting account. Do not upload to GitHub.\n"
                . "define('DB_HOST', " . var_export($host, true) . ");\n"
                . "define('DB_USER', " . var_export($user, true) . ");\n"
                . "define('DB_PASS', " . var_export($pass, true) . ");\n"
                . "define('DB_NAME', " . var_export($name, true) . ");\n";
            if (file_put_contents(__DIR__ . '/config.local.php', $localConfig, LOCK_EX) === false) {
                throw new RuntimeException('Could not save config.local.php. Check folder write permissions.');
            }
            @chmod(__DIR__ . '/config.local.php', 0600);
            $installed = true;
            $success = 'Database connected and tables created. Your administrator account is ready.';
            $db->close();
        } catch (Throwable $e) {
            error_log('CRM setup: ' . $e->getMessage());
            $error = 'Setup failed. Check the MySQL hostname, database name, username and password, then try again. Details have been saved to the server error log.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>First-time setup | Dodoma Furniture CRM</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--navy:#101827;--panel:#182437;--muted:#aab6c8;--orange:#ff8a35}
body{min-height:100vh;background:radial-gradient(circle at 15% 10%,#263852 0,transparent 34%),var(--navy);color:#f7f9fc;font-family:system-ui,-apple-system,Segoe UI,sans-serif}
.wrap{max-width:760px;margin:42px auto;padding:0 16px}.panel{background:rgba(24,36,55,.94);border:1px solid #34445a;border-radius:20px;padding:clamp(22px,4vw,38px);box-shadow:0 24px 70px #0005}
.form-control{background:#101a29;border:1px solid #40516a;color:#fff;padding:12px}.form-control:focus{background:#101a29;color:#fff;border-color:var(--orange);box-shadow:0 0 0 .2rem #ff8a3530}.form-label{color:#e8edf5;font-weight:600}.muted{color:var(--muted)}.btn-primary{background:var(--orange);border-color:var(--orange);color:#161b22;font-weight:700}.btn-primary:hover{background:#ff9d57;border-color:#ff9d57;color:#161b22}.section-label{color:#ffb078;font-size:.78rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
</style>
</head>
<body><main class="wrap"><section class="panel">
<div class="mb-4"><div class="section-label mb-2">Dodoma Furniture CRM</div><h1 class="h3 fw-bold mb-2">First-time database setup</h1><p class="muted mb-0">Connect your InfinityFree MySQL database and create your administrator account. This is required once before using the CRM.</p></div>
<?php if($installed): ?>
<div class="alert alert-success">Setup is already complete. Your database configuration is saved on this hosting account.</div>
<a class="btn btn-primary px-4" href="login.php">Go to sign in</a>
<?php else: ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<?php if($success): ?><div class="alert alert-success"><?= h($success) ?> <a href="login.php" class="alert-link">Continue to sign in</a>.</div><?php endif; ?>
<form method="post" autocomplete="off">
<input type="hidden" name="setup_csrf" value="<?= h($_SESSION['setup_csrf']) ?>">
<div class="section-label mb-3">InfinityFree MySQL details</div>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">MySQL Hostname</label><input class="form-control" name="db_host" placeholder="sqlXXX.infinityfree.com" required></div>
<div class="col-md-6"><label class="form-label">Database Name</label><input class="form-control" name="db_name" placeholder="if0_XXXXXXXX_database" required></div>
<div class="col-md-6"><label class="form-label">MySQL Username</label><input class="form-control" name="db_user" placeholder="if0_XXXXXXXX" required></div>
<div class="col-md-6"><label class="form-label">MySQL Password</label><input class="form-control" type="password" name="db_pass" autocomplete="new-password" required></div>
</div>
<hr class="border-secondary my-4">
<div class="section-label mb-3">Create administrator account</div>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Administrator full name</label><input class="form-control" name="admin_name" value="System Administrator" required></div>
<div class="col-md-6"><label class="form-label">Username</label><input class="form-control" name="admin_user" value="admin" required></div>
<div class="col-md-6"><label class="form-label">Password (minimum 8 characters)</label><input class="form-control" type="password" name="admin_pass" minlength="8" required autocomplete="new-password"></div>
</div>
<p class="muted small mt-3">Your database password is saved in a private server-side file. It is not displayed in the browser or included in the GitHub repository.</p>
<button class="btn btn-primary btn-lg w-100 mt-2" type="submit">Connect database &amp; install CRM</button>
</form>
<?php endif; ?>
</section><p class="text-center muted small mt-3">Secure first-run installation · Dodoma Furniture CRM</p></main></body></html>
