<?php
require_once '../config/config.php';
require_once '../config/auth.php';
include '../includes/header.php';

$perPage=15;
$total=notificationCount($conn,'Admin',(int)$_SESSION['user_id']);
$totalPages=max(1,(int)ceil($total/$perPage));
$page=min(validInt($_GET['page']??1)?:1,$totalPages);
$notifications=getNotifications($conn,'Admin',(int)$_SESSION['user_id'],$perPage,false,($page-1)*$perPage);
?>
<div class="wrapper"><?php include '../includes/sidebar.php'; ?><div class="main"><?php include '../includes/topbar.php'; ?><main class="content notifications-page">
<div class="page-header"><div><h2>Notifications</h2><p>Updates and reminders for your account.</p></div><?php if($total>0){ ?><form action="notification-actions.php" method="POST" class="notification-page-head-action"><input type="hidden" name="action" value="all_read"><input type="hidden" name="page" value="<?= $page ?>"><button class="partner-cancel-btn" type="submit"><i class="fa-regular fa-envelope-open"></i> Mark All Read</button></form><?php } ?></div>
<section class="table-card notification-list-card"><div class="notification-list notification-full-list"><?php if($notifications){ foreach($notifications as $notification){ ?><article class="notification-item <?= (int)$notification['is_read']===0?'unread':'' ?>"><span class="notification-type <?= e($notification['type']) ?>"><i class="fa-solid <?= $notification['type']==='success'?'fa-circle-check':($notification['type']==='warning'?'fa-triangle-exclamation':($notification['type']==='error'?'fa-circle-xmark':'fa-bell')) ?>"></i></span><a class="notification-copy" href="open-notification.php?id=<?= (int)$notification['id'] ?>"><strong><?= e($notification['title']) ?></strong><small><?= e($notification['message']) ?> &middot; <?= e(notificationTimeAgo($notification['created_at'])) ?></small></a><span class="notification-item-actions"><?php if((int)$notification['is_read']===0){ ?><form action="notification-actions.php" method="POST"><input type="hidden" name="action" value="read"><input type="hidden" name="id" value="<?= (int)$notification['id'] ?>"><input type="hidden" name="page" value="<?= $page ?>"><button type="submit" title="Mark as read" aria-label="Mark as read"><i class="fa-regular fa-envelope-open"></i></button></form><?php } ?><form action="notification-actions.php" method="POST"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$notification['id'] ?>"><input type="hidden" name="page" value="<?= $page ?>"><button class="delete-notification" type="submit" title="Delete notification" aria-label="Delete notification"><i class="fa-regular fa-trash-can"></i></button></form></span></article><?php } }else{ ?><div class="notification-empty"><i class="fa-regular fa-bell"></i><strong>No notifications yet</strong><span>New updates will appear here.</span></div><?php } ?></div></section>
<?php if($totalPages>1){ ?><nav class="notification-pagination" aria-label="Notification pages"><?php if($page>1){ ?><a href="notifications.php?page=<?= $page-1 ?>"><i class="fa-solid fa-chevron-left"></i> Previous</a><?php } ?><span>Page <?= $page ?> of <?= $totalPages ?></span><?php if($page<$totalPages){ ?><a href="notifications.php?page=<?= $page+1 ?>">Next <i class="fa-solid fa-chevron-right"></i></a><?php } ?></nav><?php } ?>
</main></div></div>
<?php include '../includes/footer.php'; ?>
