<?php
require_once '../config/config.php';
require_once '../config/auth.php';

if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: notifications.php'); exit; }
$action=validEnum($_POST['action']??'', ['read','all_read','delete']);
$recipientId=(int)$_SESSION['user_id'];
if($action==='read') markNotificationRead($conn,validInt($_POST['id']??null),'Admin',$recipientId);
if($action==='all_read') markAllNotificationsRead($conn,'Admin',$recipientId);
if($action==='delete') deleteNotification($conn,validInt($_POST['id']??null),'Admin',$recipientId);
$page=validInt($_POST['page']??1)?:1;
header('Location: notifications.php?page='.$page);
exit;
