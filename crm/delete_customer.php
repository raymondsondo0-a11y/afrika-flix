<?php
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){redirect('customers.php');}
$id=(int)($_POST['id']??0);
$q=$conn->prepare('SELECT COUNT(*) n FROM purchases WHERE customer_id=?');$q->bind_param('i',$id);$q->execute();$p=(int)$q->get_result()->fetch_assoc()['n'];
$q=$conn->prepare('SELECT COUNT(*) n FROM followups WHERE customer_id=?');$q->bind_param('i',$id);$q->execute();$f=(int)$q->get_result()->fetch_assoc()['n'];
if($p||$f){flash('This customer has sales or follow-up history. Edit the record instead to preserve business history.','warning');redirect('customers.php');}
$q=$conn->prepare('DELETE FROM customers WHERE id=?');$q->bind_param('i',$id);$q->execute();flash('Customer deleted.');redirect('customers.php');
