<?php

require_once("auth.php");

include("../includes/header.php");

$partner_id = $_SESSION['partner_id'];

if(!isset($_GET['id'])){

    header("Location: all-leads.php");
    exit;

}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
SELECT
    leads.*
FROM leads
WHERE
id=?
AND partner_id=?
LIMIT 1
");

$stmt->bind_param(
"ii",
$id,
$partner_id
);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows==0){

    die("Access Denied");

}

$row = $result->fetch_assoc();

?>

<div class="wrapper">

<?php include("../includes/sidebar-partner.php"); ?>

<div class="main">

<?php include("../includes/topbar-partner.php"); ?>

<div class="content">

<h2>Lead Details</h2>

<table class="table">

<tr>
<th width="250">Customer Name</th>
<td><?= htmlspecialchars($row['customer_name']); ?></td>
</tr>

<tr>
<th>Mobile</th>
<td><?= htmlspecialchars($row['mobile']); ?></td>
</tr>

<tr>
<th>Alternate Mobile</th>
<td><?= htmlspecialchars($row['alternate_mobile']); ?></td>
</tr>

<tr>
<th>Loan Type</th>
<td><?= htmlspecialchars($row['loan_type']); ?></td>
</tr>

<tr>
<th>Loan Amount</th>
<td>₹ <?= number_format($row['loan_amount']); ?></td>
</tr>

<tr>
<th>Monthly Income</th>
<td>₹ <?= number_format($row['monthly_income']); ?></td>
</tr>

<tr>
<th>City</th>
<td><?= htmlspecialchars($row['city']); ?></td>
</tr>

<tr>
<th>State</th>
<td><?= htmlspecialchars($row['state']); ?></td>
</tr>
<tr>

<th>Status</th>

<td>

<?php

$status = strtolower($row['status']);

$class = "new";

switch($status){

case "approved":
$class="approved";
break;

case "rejected":
$class="rejected";
break;

case "contacted":
$class="contacted";
break;

case "documents pending":
$class="documents-pending";
break;

case "bank processing":
$class="bank-processing";
break;

case "disbursed":
$class="disbursed";
break;

}

?>

<span class="badge <?= $class; ?>">

<?= htmlspecialchars($row['status']); ?>

</span>

</td>

</tr>

<tr>

<th>Remarks</th>

<td>

<?= nl2br(htmlspecialchars($row['remarks'])); ?>

</td>

</tr>

</table>

<br>

<a
href="all-leads.php"
class="btn">

← Back to My Leads

</a>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>