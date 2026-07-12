<?php
$pageTitles=[
 'dashboard.php'=>'Dashboard','all-leads.php'=>'Lead Management','add-lead.php'=>'Add New Lead','edit-lead.php'=>'Edit Lead','view-lead.php'=>'Lead Details',
 'all-partners.php'=>'Partner Management','add-partner.php'=>'Add Partner','edit-partner.php'=>'Edit Partner','view-partner.php'=>'Partner Details','partner-bank.php'=>'Partner Bank','view-partner-bank.php'=>'Partner Bank Details','partner-bank-details.php'=>'Partner Bank Details','partner-wise-leads.php'=>'Partner Performance','partner-commission-history.php'=>'Commission History',
 'all-banks.php'=>'Bank Management','add-bank.php'=>'Add Bank','edit-bank.php'=>'Edit Bank','bank-details.php'=>'Bank Details','bank-products.php'=>'Loan Products','add-bank-product.php'=>'Add Loan Product','edit-bank-product.php'=>'Edit Loan Product',
 'document-master.php'=>'Document Master','document-categories.php'=>'Document Categories','view-documents.php'=>'Documents','upload-document.php'=>'Upload Document','contact-enquiries.php'=>'Contact Enquiries','cibil-leads.php'=>'CIBIL Leads','activity-logs.php'=>'Activity Logs','login-history.php'=>'Login History','my-profile.php'=>'My Profile','change-password.php'=>'Change Password'
];
$pageTitles['notifications.php']='Notifications';
$currentFile=basename($_SERVER['PHP_SELF']); $topbarTitle=$pageTitles[$currentFile]??'Laksh CRM';
$displayName=$_SESSION['user_name']??'Administrator'; $displayRole=$_SESSION['user_role']??'Admin';
$adminNotificationId=(int)($_SESSION['user_id']??0); $adminUnreadCount=unreadNotificationCount($conn,'Admin',$adminNotificationId); $adminNotifications=getNotifications($conn,'Admin',$adminNotificationId,5);
?>
<header class="topbar">
    <div class="topbar-left">
        <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Open navigation"><i class="fa-solid fa-bars"></i></button>
        <div class="topbar-title"><h2><?= e($topbarTitle) ?></h2><div class="breadcrumb">Laksh CRM&nbsp; / &nbsp;<span><?= e($topbarTitle) ?></span></div></div>
    </div>
    <div class="topbar-actions">
        <div class="topbar-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" placeholder="Search CRM..." aria-label="Search CRM"></div>
        <div class="notification-menu" id="notificationMenu"><button class="topbar-icon" id="notificationButton" type="button" aria-label="Notifications" aria-expanded="false"><i class="fa-regular fa-bell"></i><?php if($adminUnreadCount>0){ ?><span class="notification-count"><?= $adminUnreadCount>99?'99+':$adminUnreadCount ?></span><?php } ?></button><div class="notification-dropdown"><div class="notification-dropdown-head"><div><strong>Notifications</strong><span><?= $adminUnreadCount>0 ? $adminUnreadCount.' unread' : 'You are all caught up' ?></span></div><a href="../admin/notifications.php">View All</a></div><div class="notification-list"><?php if($adminNotifications){ foreach($adminNotifications as $notification){ ?><a class="notification-item <?= (int)$notification['is_read']===0?'unread':'' ?>" href="open-notification.php?id=<?= (int)$notification['id'] ?>"><span class="notification-type <?= e($notification['type']) ?>"><i class="fa-solid <?= $notification['type']==='success'?'fa-circle-check':($notification['type']==='warning'?'fa-triangle-exclamation':($notification['type']==='error'?'fa-circle-xmark':'fa-bell')) ?>"></i></span><span><strong><?= e($notification['title']) ?></strong><small><?= e(notificationTimeAgo($notification['created_at'])) ?></small></span><i class="notification-unread-dot"></i></a><?php } }else{ ?><div class="notification-empty"><i class="fa-regular fa-bell"></i><span>No notifications yet</span></div><?php } ?></div></div></div>
        <div class="profile-menu" id="profileMenu">
            <button class="profile-button" id="profileButton" type="button" aria-expanded="false">
                <span class="profile-avatar"><?= e(strtoupper(substr($displayName,0,1))) ?></span>
                <span class="profile-copy"><strong><?= e($displayName) ?></strong><small><?= e($displayRole) ?></small></span>
                <i class="fa-solid fa-chevron-down" style="font-size:9px;color:#94a3b8"></i>
            </button>
            <div class="profile-dropdown"><a href="../admin/my-profile.php"><i class="fa-regular fa-user"></i> My Profile</a><a href="../admin/change-password.php"><i class="fa-solid fa-key"></i> Change Password</a><a class="logout-link" href="../admin/logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></div>
        </div>
    </div>
</header>
