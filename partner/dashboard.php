<?php

require_once("auth.php");

include("../includes/header.php");

// Logged In Partner
$partner_id = $_SESSION['partner_id'];

// Dashboard Statistics
$totalLeads = $conn->query("
SELECT COUNT(*) total
FROM leads
WHERE partner_id='$partner_id'
")->fetch_assoc()['total'];

$newLeads = $conn->query("
SELECT COUNT(*) total
FROM leads
WHERE partner_id='$partner_id'
AND status='New'
")->fetch_assoc()['total'];

$approvedLeads = $conn->query("
SELECT COUNT(*) total
FROM leads
WHERE partner_id='$partner_id'
AND status='Approved'
")->fetch_assoc()['total'];

$rejectedLeads = $conn->query("
SELECT COUNT(*) total
FROM leads
WHERE partner_id='$partner_id'
AND status='Rejected'
")->fetch_assoc()['total'];

$recent = $conn->query("
SELECT
id,
customer_name,
mobile,
loan_type,
status
FROM leads
WHERE partner_id='$partner_id'
ORDER BY id DESC
LIMIT 5
");

?>

<div class="wrapper">

<?php include("../includes/sidebar-partner.php"); ?>

<div class="main">

<?php include("../includes/topbar-partner.php"); ?>

<div class="content">

<div class="cards">

<div class="card-box">
    <h2><?= $totalLeads; ?></h2>
    <p>Total Leads</p>
</div>

<div class="card-box">
    <h2><?= $newLeads; ?></h2>
    <p>New Leads</p>
</div>

<div class="card-box">
    <h2><?= $approvedLeads; ?></h2>
    <p>Approved Leads</p>
</div>

<div class="card-box">
    <h2><?= $rejectedLeads; ?></h2>
    <p>Rejected Leads</p>
</div>

</div>

<h2 style="margin:30px 0 15px;">
    Recent Leads
</h2>

<table class="table">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Mobile</th>
    <th>Loan Type</th>
    <th>Status</th>
</tr>
<?php while($row = $recent->fetch_assoc()){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['customer_name']); ?></td>

<td><?= htmlspecialchars($row['mobile']); ?></td>

<td><?= htmlspecialchars($row['loan_type']); ?></td>

<td>

<?php

$status = strtolower($row['status']);

$class = "new";

switch($status){

    case "approved":
        $class = "approved";
        break;

    case "rejected":
        $class = "rejected";
        break;

    case "contacted":
        $class = "contacted";
        break;

    case "documents pending":
        $class = "documents-pending";
        break;

    case "bank processing":
        $class = "bank-processing";
        break;

    case "disbursed":
        $class = "disbursed";
        break;

    default:
        $class = "new";

}

?>

<span class="badge <?= $class; ?>">
    <?= htmlspecialchars($row['status']); ?>
</span>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>