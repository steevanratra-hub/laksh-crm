<?php $partnerPage=basename($_SERVER['PHP_SELF']); ?>
<aside class="sidebar" id="adminSidebar">
    <a class="sidebar-brand" href="../partner/dashboard.php"><span class="sidebar-brand-mark">L</span><span><strong>LAKSH CRM</strong><small>Partner Workspace</small></span></a>
    <nav class="sidebar-nav" aria-label="Partner navigation"><ul>
        <li class="sidebar-section">Workspace</li>
        <li><a class="<?= $partnerPage==='dashboard.php'?'active':'' ?>" href="../partner/dashboard.php"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a></li>
        <li><a class="<?= $partnerPage==='add-lead.php'?'active':'' ?>" href="../partner/add-lead.php"><i class="fa-solid fa-user-plus"></i><span>Add Lead</span></a></li>
        <li><a class="<?= in_array($partnerPage,['all-leads.php','view-lead.php','documents.php','upload-document.php'],true)?'active':'' ?>" href="../partner/all-leads.php"><i class="fa-solid fa-users"></i><span>My Leads</span></a></li>
        <li><a class="<?= $partnerPage==='commission-history.php'?'active':'' ?>" href="../partner/commission-history.php"><i class="fa-solid fa-indian-rupee-sign"></i><span>Commission History</span></a></li>
        <li class="sidebar-section">Account</li>
        <li><a class="<?= $partnerPage==='bank-details.php'?'active':'' ?>" href="../partner/bank-details.php"><i class="fa-solid fa-building-columns"></i><span>Bank Details</span></a></li>
        <li><a class="<?= $partnerPage==='my-profile.php'?'active':'' ?>" href="../partner/my-profile.php"><i class="fa-solid fa-circle-user"></i><span>My Profile</span></a></li>
        <li><a class="<?= $partnerPage==='change-password.php'?'active':'' ?>" href="../partner/change-password.php"><i class="fa-solid fa-key"></i><span>Change Password</span></a></li>
        <li><a class="nav-danger" href="../partner/logout.php" onclick="return confirm('Logout?');"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Logout</span></a></li>
    </ul></nav>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
