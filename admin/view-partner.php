<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

if(!isset($_GET['id'])){
    header("Location: all-partners.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM partners WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows==0){
    header("Location: all-partners.php");
    exit;
}

$partner = $result->fetch_assoc();

$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM leads WHERE partner_id='$id'"))['total'];
$approved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM leads WHERE partner_id='$id' AND status='Approved'"))['total'];
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM leads WHERE partner_id='$id' AND status='Pending'"))['total'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM leads WHERE partner_id='$id' AND status='Rejected'"))['total'];

$recentLeads = mysqli_query($conn,"
SELECT *
FROM leads
WHERE partner_id='$id'
ORDER BY id DESC
LIMIT 10
");
?>
<div class="wrapper">
<?php include "../includes/sidebar.php"; ?>
<div class="main">
<?php include "../includes/topbar.php"; ?>
<div class="content">

<div class="page-header">
    <div class="profile-left">
        <div class="avatar"><?= strtoupper(substr($partner['partner_name'],0,1)); ?></div>
        <div>
            <h2><?= htmlspecialchars($partner['partner_name']); ?></h2>
            <p>Partner ID #<?= $partner['id']; ?></p>
        </div>
    </div>
    <div>
        <span class="badge <?= strtolower($partner['status'])=="inactive" ? "rejected":"approved"; ?>">
            <?= htmlspecialchars($partner['status']); ?>
        </span>
        <a href="all-partners.php" class="btn-back">← Back</a>
    </div>
</div>

<div class="stats-grid">
<div class="stat-card total"><span>Total Leads</span><h2><?= $total ?></h2></div>
<div class="stat-card approved"><span>Approved</span><h2><?= $approved ?></h2></div>
<div class="stat-card pending"><span>Pending</span><h2><?= $pending ?></h2></div>
<div class="stat-card rejected"><span>Rejected</span><h2><?= $rejected ?></h2></div>
</div>

<div class="profile-grid">
<div class="info-card"><h4>📞 Mobile</h4><p><?= htmlspecialchars($partner['mobile']) ?></p></div>
<div class="info-card"><h4>✉️ Email</h4><p><?= htmlspecialchars($partner['email']) ?></p></div>
<div class="info-card"><h4>🏙 City</h4><p><?= htmlspecialchars($partner['city']) ?></p></div>
<div class="info-card"><h4>🌍 State</h4><p><?= htmlspecialchars($partner['state']) ?></p></div>
<div class="info-card"><h4>💰 Commission</h4><p><?= number_format($partner['commission'],2) ?>%</p></div>
<div class="info-card"><h4>📅 Joined</h4><p><?= !empty($partner['created_at'])?date("d M Y",strtotime($partner['created_at'])):"-" ?></p></div>
</div>

<!-- Recent Leads -->
<div class="recent-section">

    <div class="section-header">
        <h3>📋 All Leads</h3>
    </div>

    <?php
    if(mysqli_num_rows($recentLeads)>0){

        while($lead=mysqli_fetch_assoc($recentLeads)){

            $class="pending";

            if(strtolower($lead['status'])=="approved"){
                $class="approved";
            }elseif(strtolower($lead['status'])=="rejected"){
                $class="rejected";
            }
    ?>

    <div class="lead-box">

        <div class="lead-left">

            <h4><?= htmlspecialchars($lead['customer_name']); ?></h4>

            <p><?= htmlspecialchars($lead['mobile']); ?></p>

            <small>
                <?= htmlspecialchars($lead['loan_type']); ?>
                •
                ₹<?= number_format($lead['loan_amount']); ?>
            </small>

        </div>

        <div class="lead-right">

            <span class="badge <?= $class; ?>">
                <?= $lead['status']; ?>
            </span>

            <br><br>

            <a href="../leads/view-lead.php?id=<?= $lead['id']; ?>" class="btn-view">
                View
            </a>

        </div>

    </div>

    <?php
        }

    }else{
    ?>

    <div class="lead-empty">
        No Leads Found
    </div>

    <?php } ?>

</div>

</div></div>
</div>
<?php include "../includes/footer.php"; ?>
