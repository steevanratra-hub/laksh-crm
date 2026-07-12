<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

$totalLeads=$conn->query("SELECT COUNT(*) total FROM leads")->fetch_assoc()['total'];
$pendingLeads=$conn->query("SELECT COUNT(*) total FROM leads WHERE status='Pending'")->fetch_assoc()['total'];
$approvedLeads=$conn->query("SELECT COUNT(*) total FROM leads WHERE status='Approved'")->fetch_assoc()['total'];
$rejectedLeads=$conn->query("SELECT COUNT(*) total FROM leads WHERE status='Rejected'")->fetch_assoc()['total'];
$totalCibilLeads=0;
$cibilStmt=$conn->prepare("SELECT COUNT(*) total FROM cibil_leads");
if($cibilStmt && $cibilStmt->execute()) $totalCibilLeads=(int)$cibilStmt->get_result()->fetch_assoc()['total'];
$todayLeads=0;
$todayStmt=$conn->prepare("SELECT COUNT(*) total FROM leads WHERE DATE(created_at)=CURDATE()");
if($todayStmt && $todayStmt->execute()) $todayLeads=(int)$todayStmt->get_result()->fetch_assoc()['total'];
$recent=$conn->query("SELECT id,customer_name,mobile,loan_type,status FROM leads ORDER BY id DESC LIMIT 6");
$monthlyData=array_fill(0,12,0);
$monthly=$conn->query("SELECT MONTH(created_at) month,COUNT(*) total FROM leads WHERE YEAR(created_at)=YEAR(CURDATE()) GROUP BY MONTH(created_at)");
while($row=$monthly->fetch_assoc()) $monthlyData[$row['month']-1]=(int)$row['total'];
?>
<div class="wrapper">
<?php include "../includes/sidebar.php"; ?>
<div class="main">
<?php include "../includes/topbar.php"; ?>
<main class="content dashboard-content">
    <section class="welcome-panel">
        <div><span class="welcome-kicker">Operations overview</span><h1>Good <?= date('H')<12?'morning':(date('H')<17?'afternoon':'evening') ?>, <?= e($_SESSION['user_name']??'Administrator') ?></div>
        <div class="welcome-actions"><span class="live-pill"><i></i></span></div>
    </section>

    <section class="cards metric-grid">
        <article class="card-box metric-card"><span class="metric-icon blue"><i class="fa-solid fa-users"></i></span><div class="metric-copy"><p>Total Leads</p><h2><?= (int)$totalLeads ?></h2><small><i class="fa-solid fa-arrow-trend-up"></i> Complete pipeline</small></div></article>
        <article class="card-box metric-card"><span class="metric-icon amber"><i class="fa-regular fa-clock"></i></span><div class="metric-copy"><p>Pending Leads</p><h2><?= (int)$pendingLeads ?></h2><small>Awaiting next action</small></div></article>
        <article class="card-box metric-card"><span class="metric-icon green"><i class="fa-solid fa-circle-check"></i></span><div class="metric-copy"><p>Approved Leads</p><h2><?= (int)$approvedLeads ?></h2><small>Successfully approved</small></div></article>
        <article class="card-box metric-card"><span class="metric-icon red"><i class="fa-solid fa-circle-xmark"></i></span><div class="metric-copy"><p>Rejected Leads</p><h2><?= (int)$rejectedLeads ?></h2><small>Requires review</small></div></article>
        <article class="card-box metric-card"><span class="metric-icon cyan"><i class="fa-solid fa-chart-line"></i></span><div class="metric-copy"><p>CIBIL Leads</p><h2><?= $totalCibilLeads ?></h2><small>Credit enquiries</small></div></article>
    </section>

    <section class="quick-actions">
        <a href="add-lead.php" class="quick-btn"><i class="fa-solid fa-user-plus"></i><div><h3>Add New Lead</h3><p>Create and assign a customer enquiry</p></div><span class="quick-arrow"><i class="fa-solid fa-arrow-right"></i></span></a>
        <a href="all-leads.php" class="quick-btn"><i class="fa-solid fa-list-check"></i><div><h3>Manage Leads</h3><p>Review your complete loan pipeline</p></div><span class="quick-arrow"><i class="fa-solid fa-arrow-right"></i></span></a>
        <a href="all-partners.php" class="quick-btn"><i class="fa-solid fa-handshake"></i><div><h3>Partner Network</h3><p>Manage channel partners and activity</p></div><span class="quick-arrow"><i class="fa-solid fa-arrow-right"></i></span></a>
    </section>

    <section class="dashboard-analytics">
        <article class="graph-card">
            <div class="panel-title"><span><i class="fa-solid fa-chart-line"></i></span><div><h3>Monthly Leads Overview</h3><small>Current year acquisition trend</small></div></div>
            <div class="card-body"><canvas id="monthlyLeadsChart"></canvas></div>
        </article>
        <aside class="dashboard-side">
            <article class="card-box summary-card"><div class="panel-title"><span><i class="fa-solid fa-calendar-day"></i></span><div><h3>Today's Activity</h3><small>Live operational summary</small></div></div><div class="summary-list"><div><span>New leads today</span><strong><?= $todayLeads ?></strong></div><div><span>Pending cases</span><strong><?= $pendingLeads ?></strong></div><div><span>Approved cases</span><strong class="success-text"><?= $approvedLeads ?></strong></div><div><span>Rejected cases</span><strong class="danger-text"><?= $rejectedLeads ?></strong></div></div></article>
            <article class="card-box system-card"><div class="panel-title"><span><i class="fa-solid fa-shield-halved"></i></span><div><h3>System Health</h3><small>Secure and operational</small></div></div><div class="system-status"><i class="fa-solid fa-circle-check"></i><div><strong>All systems operational</strong><span>Database connected · v1.0</span></div></div><small class="server-time">Updated <?= date('d M Y, h:i A') ?></small></article>
        </aside>
    </section>

    <section class="recent-section">
        <div class="section-title-row"><div><h2>Recent Leads</h2><p>Latest customer enquiries added to the CRM</p></div><a href="all-leads.php" class="text-link">View all leads <i class="fa-solid fa-arrow-right"></i></a></div>
        <div class="table-card"><div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Customer</th><th>Mobile</th><th>Loan Product</th><th>Status</th><th></th></tr></thead><tbody>
        <?php while($row=$recent->fetch_assoc()){ $status=strtolower($row['status']); $class=$status==='approved'?'approved':($status==='rejected'?'rejected':'pending'); ?>
        <tr><td>#<?= (int)$row['id'] ?></td><td><div class="customer-cell"><span><?= e(strtoupper(substr($row['customer_name'],0,1))) ?></span><strong><?= e($row['customer_name']) ?></strong></div></td><td><?= e($row['mobile']) ?></td><td><?= e($row['loan_type']) ?></td><td><span class="badge <?= $class ?>"><?= e($row['status']) ?></span></td><td><a class="row-action" href="view-lead.php?id=<?= (int)$row['id'] ?>"><i class="fa-solid fa-arrow-right"></i></a></td></tr>
        <?php } ?></tbody></table></div></div>
    </section>
</main></div></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartCanvas=document.getElementById('monthlyLeadsChart');
if(chartCanvas){new Chart(chartCanvas,{type:'line',data:{labels:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],datasets:[{data:<?= json_encode($monthlyData) ?>,borderColor:'#2563eb',borderWidth:3,backgroundColor:'rgba(37,99,235,.10)',fill:true,tension:.42,pointRadius:3,pointHoverRadius:6,pointBackgroundColor:'#2563eb',pointBorderColor:'#fff',pointBorderWidth:2}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{backgroundColor:'#0f172a',padding:12,displayColors:false}},scales:{x:{grid:{display:false},ticks:{color:'#8493a7'}},y:{beginAtZero:true,grid:{color:'rgba(148,163,184,.15)'},ticks:{stepSize:1,color:'#8493a7'}}}}})}
</script>
<?php include "../includes/footer.php"; ?>
