<?php require_once __DIR__.'/auth.php'; require_login(); $pageTitle=$pageTitle??APP_NAME; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($pageTitle)?> | <?=e(APP_NAME)?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-dark topbar px-3"><a class="navbar-brand fw-bold" href="dashboard.php">DODOMA FURNITURE CRM</a><div class="text-white small"><?=e($_SESSION['full_name']??'')?> · <?=e($_SESSION['role']??'')?></div></nav>
<div class="app-shell"><aside class="sidebar"><div class="side-label">WORKSPACE</div>
<a href="dashboard.php">▦ Dashboard</a><a href="customers.php">♙ Customers</a><a href="purchases.php">▣ Purchases</a><a href="followups.php">◷ Follow-ups</a><a href="reports.php">▤ Reports</a>
<?php if(($_SESSION['role']??'')==='admin'):?><a href="users.php">♧ Users</a><?php endif;?>
<a class="logout-link" href="logout.php">↪ Logout</a></aside><main class="main-content">
<?php if(!empty($_SESSION['flash'])): $f=$_SESSION['flash'];unset($_SESSION['flash']);?><div class="alert alert-<?=e($f['type'])?> alert-dismissible fade show"><?=e($f['message'])?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif;?>
