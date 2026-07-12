<?php
$adminPage=basename($_SERVER['PHP_SELF']);
function navActive($pages){ global $adminPage; return in_array($adminPage,(array)$pages,true)?'active':''; }
?>
<aside class="sidebar" id="adminSidebar">
    <a class="sidebar-brand" href="../admin/dashboard.php">
        <span class="sidebar-brand-mark">L</span>
        <span><strong>LAKSH CRM</strong><small>Finance Operations</small></span>
    </a>
    <nav class="sidebar-nav" aria-label="Admin navigation">
        <ul>
            <li class="sidebar-section">Overview</li>
            <li><a class="<?= navActive('dashboard.php') ?>" href="../admin/dashboard.php"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a></li>

            <li class="sidebar-section">Customer Management</li>
            <li><a class="<?= navActive(['all-leads.php','view-lead.php','edit-lead.php']) ?>" href="../admin/all-leads.php"><i class="fa-solid fa-users"></i><span>All Leads</span></a></li>
            <li><a class="<?= navActive('add-lead.php') ?>" href="../admin/add-lead.php"><i class="fa-solid fa-user-plus"></i><span>Add Lead</span></a></li>
            <li><a class="<?= navActive(['contact-enquiries.php','view-enquiry.php']) ?>" href="../admin/contact-enquiries.php"><i class="fa-solid fa-inbox"></i><span>Contact Enquiries</span></a></li>
            <li><a class="<?= navActive(['cibil-leads.php','view-cibil-lead.php']) ?>" href="../admin/cibil-leads.php"><i class="fa-solid fa-chart-line"></i><span>CIBIL Leads</span></a></li>

            <li class="sidebar-section">Partner Network</li>
            <li><a class="<?= navActive(['all-partners.php','view-partner.php','edit-partner.php']) ?>" href="../admin/all-partners.php"><i class="fa-solid fa-handshake"></i><span>Partners</span></a></li>
        <li><a class="<?= navActive('add-partner.php') ?>" href="../admin/add-partner.php"><i class="fa-solid fa-user-tie"></i><span>Add Partner</span></a></li>
        <li><a class="<?= navActive(['partner-bank.php','view-partner-bank.php']) ?>" href="../admin/partner-bank.php"><i class="fa-solid fa-building-columns"></i><span>Partner Bank</span></a></li>
        <li><a class="<?= navActive(['partner-wise-leads.php','view-partner-leads.php']) ?>" href="../admin/partner-wise-leads.php"><i class="fa-solid fa-chart-column"></i><span>Partner Performance</span></a></li>
            <li><a class="<?= navActive('partner-commission-history.php') ?>" href="../admin/partner-commission-history.php"><i class="fa-solid fa-indian-rupee-sign"></i><span>Commissions</span></a></li>

            <li class="sidebar-section">Banking & Products</li>
            <li><a class="<?= navActive(['all-banks.php','bank-details.php','add-bank.php','edit-bank.php']) ?>" href="../admin/all-banks.php"><i class="fa-solid fa-building-columns"></i><span>Banks</span></a></li>
            <li><a class="<?= navActive(['bank-products.php','add-bank-product.php','edit-bank-product.php']) ?>" href="../admin/bank-products.php"><i class="fa-solid fa-layer-group"></i><span>Loan Products</span></a></li>

            <li class="sidebar-section">Documents</li>
            <li><a class="<?= navActive(['document-master.php','document-categories.php']) ?>" href="../admin/document-master.php"><i class="fa-solid fa-file-shield"></i><span>Document Master</span></a></li>
            <li><a class="<?= navActive(['view-documents.php','upload-document.php']) ?>" href="../admin/view-documents.php"><i class="fa-solid fa-folder-open"></i><span>View Documents</span></a></li>

            <?php if(function_exists('hasPermission') && (hasPermission('activity.view')||hasPermission('login_history.view'))){ ?>
            <li class="sidebar-section">Security</li>
            <?php if(hasPermission('activity.view')){ ?><li><a class="<?= navActive('activity-logs.php') ?>" href="../admin/activity-logs.php"><i class="fa-solid fa-clock-rotate-left"></i><span>Activity Logs</span></a></li><?php } ?>
            <?php if(hasPermission('login_history.view')){ ?><li><a class="<?= navActive('login-history.php') ?>" href="../admin/login-history.php"><i class="fa-solid fa-shield-halved"></i><span>Login History</span></a></li><?php } ?>
            <?php } ?>

            <li class="sidebar-section">Account</li>
            <li><a class="<?= navActive('my-profile.php') ?>" href="../admin/my-profile.php"><i class="fa-solid fa-circle-user"></i><span>My Profile</span></a></li>
            <li><a class="<?= navActive('change-password.php') ?>" href="../admin/change-password.php"><i class="fa-solid fa-key"></i><span>Change Password</span></a></li>
            <li><a class="nav-danger" href="../admin/logout.php" onclick="return confirm('Are you sure you want to logout?');"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Logout</span></a></li>
        </ul>
    </nav>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
