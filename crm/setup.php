<?php
declare(strict_types=1);
/**
 * One-time InfinityFree installer for Dodoma Furniture CRM.
 * Creates private config.local.php and required tables in the selected database.
 */
$done = is_file(__DIR__ . '/config.local.php');
$error = '';
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$done) {
    $host = trim($_POST['db_host'] ?? 'sql102.infinityfree.com');
    $user = trim($_POST['db_user'] ?? 'if0_41484679');
    $name = trim($_POST['db_name'] ?? '');
    $pass = (string)($_POST['db_pass'] ?? '');
    $adminName = trim($_POST['admin_name'] ?? 'System Administrator');
    $adminUser = trim($_POST['admin_user'] ?? 'admin');
    $adminPass = (string)($_POST['admin_pass'] ?? '');
    if (!$host || !$user || !$name || !$adminName || !$adminUser || strlen($adminPass) < 8) {
        $error = 'Jaza taarifa zote. Password ya admin iwe na angalau herufi 8.';
    } else {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $db = new mysqli($host, $user, $pass, $name);
            $db->set_charset('utf8mb4');
            $sql = [
                "CREATE TABLE IF NOT EXISTS users (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(150) NOT NULL, username VARCHAR(60) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, role ENUM('admin','staff') NOT NULL DEFAULT 'staff') ENGINE=InnoDB",
                "CREATE TABLE IF NOT EXISTS customers (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(150) NOT NULL, phone VARCHAR(30) NOT NULL, whatsapp VARCHAR(30) DEFAULT NULL, location VARCHAR(100) NOT NULL, notes TEXT DEFAULT NULL, segment VARCHAR(30) NOT NULL DEFAULT 'New', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_customer_name(full_name), INDEX idx_customer_phone(phone), INDEX idx_customer_segment(segment), INDEX idx_customer_location(location)) ENGINE=InnoDB",
                "CREATE TABLE IF NOT EXISTS purchases (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, customer_id INT UNSIGNED NOT NULL, product_category VARCHAR(80) NOT NULL, product_name VARCHAR(150) NOT NULL, price DECIMAL(15,2) NOT NULL, payment_method ENUM('Cash','Mobile Money','Bank') NOT NULL, purchase_date DATE NOT NULL, INDEX idx_purchase_customer(customer_id), INDEX idx_purchase_date(purchase_date), INDEX idx_purchase_category(product_category), CONSTRAINT fk_purchase_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE) ENGINE=InnoDB",
                "CREATE TABLE IF NOT EXISTS followups (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, customer_id INT UNSIGNED NOT NULL, message TEXT NOT NULL, followup_date DATE NOT NULL, status ENUM('Pending','Done') NOT NULL DEFAULT 'Pending', INDEX idx_followup_customer(customer_id), INDEX idx_followup_date(followup_date), INDEX idx_followup_status(status), CONSTRAINT fk_followup_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE RESTRICT ON UPDATE CASCADE) ENGINE=InnoDB"
            ];
            foreach ($sql as $statement) $db->query($statement);
            $q = $db->prepare('SELECT id FROM users WHERE username=? LIMIT 1');
            $q->bind_param('s', $adminUser); $q->execute();
            if (!$q->get_result()->fetch_assoc()) {
                $hash = password_hash($adminPass, PASSWORD_DEFAULT);
                $role = 'admin';
                $ins = $db->prepare('INSERT INTO users(full_name,username,password,role) VALUES(?,?,?,?)');
                $ins->bind_param('ssss', $adminName, $adminUser, $hash, $role); $ins->execute();
            }
            $db->close();
            $config = "<?php\n// Private InfinityFree database settings. Do not commit this file.\ndefine('DB_HOST', " . var_export($host, true) . ");\ndefine('DB_USER', " . var_export($user, true) . ");\ndefine('DB_PASS', " . var_export($pass, true) . ");\ndefine('DB_NAME', " . var_export($name, true) . ");\n";
            $target = __DIR__ . '/config.local.php';
            if (file_put_contents($target, $config, LOCK_EX) === false) {
                throw new RuntimeException('Imeshindikana kuhifadhi config.local.php. Hakikisha folder lina ruhusa ya kuandika.');
            }
            @chmod($target, 0600);
            $success = true;
            $done = true;
        } catch (Throwable $e) {
            $error = 'Setup imeshindwa: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}
?><!doctype html><html lang="sw"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CRM Setup</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>body{background:#f3f5f7;color:#202733}.wrap{max-width:560px;margin:5vh auto;padding:28px;background:#fff;border:1px solid #e5e9ef;border-radius:18px;box-shadow:0 12px 40px #17203312}.form-control{padding:11px}</style></head><body><main class="wrap"><h3 class="mb-1">Dodoma Furniture CRM</h3><p class="text-secondary mb-4">First-time database setup</p>
<?php if ($success): ?><div class="alert alert-success">Setup imekamilika. Database imeunganishwa na admin account imetengenezwa. Sasa fungua login.</div><a class="btn btn-primary w-100" href="login.php">Endelea kwenda Login</a>
<?php elseif ($done): ?><div class="alert alert-info">CRM tayari imesanidiwa. Kwa usalama, setup imefungwa.</div><a class="btn btn-primary w-100" href="login.php">Nenda Login</a>
<?php else: ?><?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
<form method="post" autocomplete="off">
<h6 class="mt-3">Database details</h6>
<label class="form-label">MySQL Hostname</label><input class="form-control mb-3" name="db_host" value="<?=htmlspecialchars($_POST['db_host']??'sql102.infinityfree.com')?> " required>
<label class="form-label">MySQL Username</label><input class="form-control mb-3" name="db_user" value="<?=htmlspecialchars($_POST['db_user']??'if0_41484679')?>" required>
<label class="form-label">Database Name</label><input class="form-control mb-3" name="db_name" value="<?=htmlspecialchars($_POST['db_name']??'')?>" required>
<label class="form-label">Database Password</label><input class="form-control mb-3" type="password" name="db_pass" required>
<hr><h6>Administrator login</h6>
<label class="form-label">Full name</label><input class="form-control mb-3" name="admin_name" value="<?=htmlspecialchars($_POST['admin_name']??'System Administrator')?>" required>
<label class="form-label">Username</label><input class="form-control mb-3" name="admin_user" value="<?=htmlspecialchars($_POST['admin_user']??'admin')?>" required>
<label class="form-label">Create password (minimum 8 characters)</label><input class="form-control mb-3" type="password" name="admin_pass" minlength="8" required>
<button class="btn btn-primary w-100 py-2">Save Configuration & Install CRM</button>
</form><p class="small text-secondary mt-3 mb-0">Baada ya setup kufanikiwa, ukurasa huu utafungwa moja kwa moja. Usishiriki password zako.</p><?php endif; ?></main></body></html>
