<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

$stmt=$conn->prepare("SELECT p.id,p.partner_name,p.mobile,pbd.id AS bank_detail_id,pbd.bank_name,pbd.account_holder_name,pbd.ifsc_code,pbd.verification_status FROM partners p LEFT JOIN partner_bank_details pbd ON pbd.partner_id=p.id ORDER BY p.partner_name ASC");
$stmt->execute();
$partners=$stmt->get_result();
?>
<div class="wrapper">
<?php include "../includes/sidebar.php"; ?>
<div class="main">
<?php include "../includes/topbar.php"; ?>
<main class="content">
    <div class="page-title-row"><div><h2>Partner Bank</h2><p>Review, verify and manage partner bank-account details.</p></div></div>
    <?php if(isset($_GET['verified'])){ ?><div class="alert-success">Partner bank details verified successfully.</div><?php } ?>
    <div class="table-card"><div class="table-responsive"><table class="table">
        <thead><tr><th>Partner Name</th><th>Mobile</th><th>Bank Name</th><th>Account Holder</th><th>IFSC</th><th>Status</th><th>Action</th></tr></thead>
        <tbody><?php while($partner=$partners->fetch_assoc()){ ?>
            <tr>
                <td><strong><?= e($partner['partner_name']) ?></strong></td>
                <td><?= e($partner['mobile']) ?></td>
                <td><?= e($partner['bank_name'] ?: '—') ?></td>
                <td><?= e($partner['account_holder_name'] ?: '—') ?></td>
                <td><?= e($partner['ifsc_code'] ?: '—') ?></td>
                <td><?php if(!$partner['bank_detail_id']){ ?><span class="badge pending">Not Submitted</span><?php } elseif($partner['verification_status']==='Verified'){ ?><span class="badge approved">Verified</span><?php } elseif($partner['verification_status']==='Rejected'){ ?><span class="badge rejected">Rejected</span><?php } else { ?><span class="badge pending">Pending</span><?php } ?></td>
                <td><div class="partner-bank-actions"><?php if($partner['bank_detail_id']){ ?><a class="lead-view-btn" href="view-partner-bank.php?id=<?= (int)$partner['bank_detail_id'] ?>">View</a><?php } ?></div></td>
            </tr>
        <?php } ?></tbody>
    </table></div></div>
</main>
</div></div>
<?php include "../includes/footer.php"; ?>
