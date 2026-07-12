<?php

require_once("auth.php");

include("../includes/header.php");

$partner_id = (int)$_SESSION['partner_id'];
$summary=$conn->prepare('SELECT IFNULL(SUM(commission_amount),0) total_commission,COUNT(*) total_records FROM partner_commissions WHERE partner_id=?'); $summary->bind_param('i',$partner_id); $summary->execute(); $summaryRow=$summary->get_result()->fetch_assoc();
$totalCommission=(float)($summaryRow['total_commission']??0); $totalRecords=(int)($summaryRow['total_records']??0);
$stmt=$conn->prepare('SELECT pc.*,l.customer_name,l.loan_amount FROM partner_commissions pc LEFT JOIN leads l ON pc.lead_id=l.id WHERE pc.partner_id=? ORDER BY pc.id DESC'); $stmt->bind_param('i',$partner_id); $stmt->execute(); $result=$stmt->get_result();

?>

<div class="wrapper">

<?php include("../includes/sidebar-partner.php"); ?>

<div class="main">

<?php include("../includes/topbar-partner.php"); ?>

<div class="content">

<h2>Commission History</h2>

<div class="cards">

<div class="card-box">

<h2>₹ <?= number_format($totalCommission,2); ?></h2>

<p>Total Commission</p>

</div>

<div class="card-box">

<h2><?= $totalRecords; ?></h2>

<p>Total Approved Leads</p>

</div>

</div>

<table class="table">

<tr>

<th>ID</th>

<th>Lead ID</th>

<th>Customer</th>

<th>Loan Amount</th>

<th>Commission</th>

<th>Status</th>

</tr>
<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= $row['lead_id']; ?></td>

<td><?= e($row['customer_name'] ?? '—'); ?></td>

<td>

₹ <?= number_format($row['loan_amount']); ?>

</td>

<td>

₹ <?= number_format($row['commission_amount'],2); ?>

</td>

<td>

<?php

$status = "Pending";

$class = "new";

if(isset($row['payment_status'])){

    if(strtolower($row['payment_status'])=="paid"){

        $status = "Paid";

        $class = "approved";

    }else{

        $status = "Pending";

        $class = "bank-processing";

    }

}

?>

<span class="badge <?= $class; ?>">

<?= $status; ?>

</span>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>
