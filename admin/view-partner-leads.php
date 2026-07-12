<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

if(!isset($_GET['id'])){
    header("Location: partner-wise-leads.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM partners WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$partner = $stmt->get_result()->fetch_assoc();

if(!$partner){
    header("Location: partner-wise-leads.php");
    exit;
}

$leads = $conn->prepare("
SELECT *
FROM leads
WHERE partner_id=?
ORDER BY id DESC
");

$leads->bind_param("i",$id);
$leads->execute();
$result = $leads->get_result();
?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="page-header">

<h2>
<?= htmlspecialchars($partner['partner_name']); ?>
 - All Leads
</h2>

<a href="partner-wise-leads.php" class="btn-sm view">
← Back
</a>

</div>

<table class="table">

<tr>

<th>ID</th>

<th>Customer</th>

<th>Mobile</th>

<th>Loan Type</th>

<th>Loan Amount</th>

<th>Status</th>

<th>Action</th>

</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<?php

$status=strtolower($row['status']);

switch($status){

case "approved":

$class="approved";

break;

case "rejected":

$class="rejected";

break;

default:

$class="pending";

}
?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['customer_name']); ?></td>

<td><?= htmlspecialchars($row['mobile']); ?></td>

<td><?= htmlspecialchars($row['loan_type']); ?></td>

<td>₹<?= number_format($row['loan_amount']); ?></td>

<td>

<span class="badge <?= $class; ?>">
<?= htmlspecialchars($row['status']); ?>
</span>

</td>

<td>

<a
class="btn-sm view"
href="view-lead.php?id=<?= $row['id']; ?>">
👁
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>