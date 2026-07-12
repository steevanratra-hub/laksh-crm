<?php
require_once '../config/config.php';
require_once '../config/auth.php';

$id=validInt($_GET['id']??null);
$target='notifications.php';
if($id){
    $stmt=$conn->prepare('SELECT target_url FROM notifications WHERE id=? AND recipient_type=? AND recipient_id=? LIMIT 1');
    $recipientType='Admin'; $recipientId=(int)$_SESSION['user_id'];
    $stmt->bind_param('isi',$id,$recipientType,$recipientId);
    $stmt->execute();
    $notification=$stmt->get_result()->fetch_assoc();
    if($notification){
        markNotificationRead($conn,$id,$recipientType,$recipientId);
        $candidate=cleanInput($notification['target_url']??'',500);
        if($candidate!==''&&!preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/)/i',$candidate)) $target=$candidate;
    }
}
header('Location: '.$target);
exit;
