<?php
require_once __DIR__.'/../config.php';
function e($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function redirect(string $to): never { header('Location: '.BASE_URL.ltrim($to,'/')); exit; }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){http_response_code(419);exit('Invalid request token. Refresh and try again.');} }
function flash(string $message,string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function refresh_customer_segment(mysqli $db,int $id): void {
 $q=$db->prepare("SELECT COALESCE(SUM(price),0) total, MAX(purchase_date) last_date FROM purchases WHERE customer_id=?");
 $q->bind_param('i',$id);$q->execute();$r=$q->get_result()->fetch_assoc();
 $spend=(float)$r['total'];$last=$r['last_date'];
 $segment=(!$last)?'New':((strtotime($last)<strtotime('-365 days'))?'Inactive':(($spend>=2000000)?'VIP':(($spend>=500000)?'Regular':'New')));
 $u=$db->prepare('UPDATE customers SET segment=? WHERE id=?');$u->bind_param('si',$segment,$id);$u->execute();
}
function refresh_all_segments(mysqli $db): void { $db->query("UPDATE customers c LEFT JOIN (SELECT customer_id,SUM(price) spend,MAX(purchase_date) last_date FROM purchases GROUP BY customer_id) p ON p.customer_id=c.id SET c.segment=CASE WHEN p.last_date IS NULL THEN 'New' WHEN p.last_date < DATE_SUB(CURDATE(),INTERVAL 365 DAY) THEN 'Inactive' WHEN COALESCE(p.spend,0)>=2000000 THEN 'VIP' WHEN COALESCE(p.spend,0)>=500000 THEN 'Regular' ELSE 'New' END"); }
function money($v): string { return 'TZS '.number_format((float)$v,0); }
