<?php
require_once 'auth.php';

if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: notifications.php'); exit; }
$action=validEnum($_POST['action']??'', ['read','all_read','delete']);
$recipientId=(int)$_SESSION['partner_id'];
if($action==='read') markNotificationRead($conn,validInt($_POST['id']??null),'Partner',$recipientId);
if($action==='all_read') markAllNotificationsRead($conn,'Partner',$recipientId);
if($action==='delete') deleteNotification($conn,validInt($_POST['id']??null),'Partner',$recipientId);
$page=validInt($_POST['page']??1)?:1;
header('Location: notifications.php?page='.$page);
exit;
