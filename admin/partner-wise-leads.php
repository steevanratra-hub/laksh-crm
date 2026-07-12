<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

/* Search */
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

/* Partner Wise Summary */
$sql = "
SELECT
    p.id,
    p.partner_name,
    p.mobile,
    p.city,

    COUNT(l.id) AS total_leads,

    SUM(CASE WHEN l.status='Approved' THEN 1 ELSE 0 END) AS approved,

    SUM(CASE WHEN l.status='Rejected' THEN 1 ELSE 0 END) AS rejected,

    SUM(
        CASE
            WHEN l.status NOT IN ('Approved','Rejected')
            THEN 1
            ELSE 0
        END
    ) AS pending,

    IFNULL(SUM(l.loan_amount),0) AS total_amount,

    IFNULL(SUM(pc.commission_amount),0) AS total_commission

FROM partners p

LEFT JOIN leads l
ON p.id=l.partner_id

LEFT JOIN partner_commissions pc
ON pc.partner_id=p.id

GROUP BY p.id
";

$result = $conn->query($sql);
?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>Partner Wise Leads</h2>

<form method="GET" style="display:flex;gap:10px;margin-bottom:20px;">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Partner"
value="<?= htmlspecialchars($search); ?>">

<button class="btn">
Search
</button>

<a href="partner-wise-leads.php" class="btn-sm view">
Reset
</a>

</form>

<table class="table">

<tr>

<th>ID</th>

<th>Partner</th>

<th>Mobile</th>

<th>Total Leads</th>

<th>Approved</th>

<th>Pending</th>

<th>Rejected</th>

<th>Loan Amount</th>

<th>Commission</th>

<th>Action</th>

</tr>

<?php

while($row=$result->fetch_assoc()){

if(
$search!=""
&&
stripos($row['partner_name'],$search)===false
&&
stripos($row['mobile'],$search)===false
){
continue;
}

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['partner_name']); ?></td>

<td><?= htmlspecialchars($row['mobile']); ?></td>

<td><?= $row['total_leads']; ?></td>

<td>
<span class="badge approved">
<?= $row['approved']; ?>
</span>
</td>

<td>
<span class="badge pending">
<?= $row['pending']; ?>
</span>
</td>
<td>
<span class="badge rejected">
<?= $row['rejected']; ?>
</span>
</td>

<td>
₹<?= number_format($row['total_amount']); ?>
</td>

<td>
₹<?= number_format($row['total_commission'],2); ?>
</td>

<td>

<a
class="btn-sm view"
href="view-partner-leads.php?id=<?= $row['id']; ?>">
👁 View Leads
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>