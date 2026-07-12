<?php
require_once "../config/config.php";
require_once "../config/auth.php";

$total = $conn->query("SELECT IFNULL(SUM(commission_amount),0) t FROM partner_commissions")->fetch_assoc()['t'];
$paid = $conn->query("SELECT IFNULL(SUM(commission_amount),0) t FROM partner_commissions WHERE payment_status='Paid'")->fetch_assoc()['t'];
$pending = $conn->query("SELECT IFNULL(SUM(commission_amount),0) t FROM partner_commissions WHERE payment_status='Pending'")->fetch_assoc()['t'];
$thisMonth = $conn->query("SELECT IFNULL(SUM(commission_amount),0) t FROM partner_commissions WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())")->fetch_assoc()['t'];

$sql="SELECT pc.*,p.partner_name,l.customer_name,l.loan_type,l.loan_amount,
(
    SELECT MAX(al.created_at)
    FROM activity_logs al
    WHERE al.action='Status Changed'
    AND al.module='Commissions'
    AND al.details=CONCAT('Commission #',pc.id,' marked Paid')
) AS paid_at
FROM partner_commissions pc
LEFT JOIN partners p ON p.id=pc.partner_id
LEFT JOIN leads l ON l.id=pc.lead_id
ORDER BY pc.id DESC";
$result=$conn->query($sql);

include "../includes/header.php";
?>
<style>
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin:20px 0}
.cardx{background:#fff;border-radius:18px;padding:22px;box-shadow:0 10px 30px rgba(0,0,0,.08)}
.cardx h2{margin:0;font-size:30px}
.cardx p{margin:8px 0 0;color:#666}
.tblwrap{background:#fff;border-radius:18px;padding:18px;box-shadow:0 10px 30px rgba(0,0,0,.08);overflow:auto}
.table{width:100%;border-collapse:collapse}
.table th{background:#2563eb;color:#fff;padding:14px}
.table td{padding:14px;border-bottom:1px solid #eee}
.badge{padding:6px 14px;border-radius:20px;color:#fff}
.approved{background:#16a34a}.pending{background:#f59e0b}
.btnpaid{background:#22c55e;color:#fff;padding:8px 14px;border-radius:8px;text-decoration:none;font-weight:600}
</style>
<div class="wrapper">
<?php include "../includes/sidebar.php"; ?>
<div class="main">
<?php include "../includes/topbar.php"; ?>
<div class="content">
<h2>💰 Commission History</h2>

<?php if(isset($_GET['paid'])){ ?>
<div style="background:#dcfce7;color:#166534;padding:12px;border-radius:10px;margin-bottom:18px">✅ Commission marked as Paid.</div>
<?php } ?>

<div class="stats">
<div class="cardx"><h2>₹<?=number_format($total,2)?></h2><p>Total</p></div>
<div class="cardx"><h2>₹<?=number_format($paid,2)?></h2><p>Paid</p></div>
<div class="cardx"><h2>₹<?=number_format($pending,2)?></h2><p>Pending</p></div>
<div class="cardx"><h2>₹<?=number_format($thisMonth,2)?></h2><p>This Month</p></div>
</div>

<div class="tblwrap">
<table class="table">
<tr><th>ID</th><th>Partner</th><th>Customer</th><th>Loan Type</th><th>Loan</th><th>Commission</th><th>Status</th><th>Date</th><th>Action</th></tr>
<?php while($r=$result->fetch_assoc()){ $c=strtolower($r['payment_status'])=="paid"?"approved":"pending"; ?>
<tr>
<td><?=$r['id']?></td>
<td><?=htmlspecialchars($r['partner_name'])?></td>
<td><?=htmlspecialchars($r['customer_name'])?></td>
<td><?=htmlspecialchars($r['loan_type'])?></td>
<td>₹<?=number_format($r['loan_amount'])?></td>
<td><b>₹<?=number_format($r['commission_amount'],2)?></b></td>
<td>
    <span class="badge <?=$c?>"><?=$r['payment_status']?></span>
    <?php if($r['payment_status']=="Paid"){ ?>
        <small class="paid-date-time"><?= !empty($r['paid_at']) ? date("d M Y, h:i A",strtotime($r['paid_at'])) : date("d M Y",strtotime($r['payment_date'])) ?></small>
    <?php } ?>
</td>
<td><?=date("d M Y",strtotime($r['created_at']))?></td>
<td>
<?php if($r['payment_status']=="Pending"){ ?>
<a class="btnpaid" href="mark-commission-paid.php?id=<?=$r['id']?>" onclick="return confirm('Mark Paid?')">💰 Mark Paid</a>
<?php } else { ?>
<span style="color:#16a34a;font-weight:700">✔ Paid</span>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>
</div>
</div></div></div>
<?php include "../includes/footer.php"; ?>
