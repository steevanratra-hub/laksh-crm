<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

if(!isset($_GET['id'])){
    header("Location: all-leads.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
SELECT
    leads.*,
    partners.partner_name,
    partners.mobile AS partner_mobile,
    partners.commission
FROM leads
LEFT JOIN partners
ON leads.partner_id = partners.id
WHERE leads.id=?
");$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows==0){
    die("Lead Not Found");
}

$row = $result->fetch_assoc();

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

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
    <td><?= htmlspecialchars($row['status']); ?></td>
</tr>
<tr>
    <th>Assigned Partner</th>
    <td>
        <?php if(!empty($row['partner_name'])){ ?>

            <a href="view-partner.php?id=<?= $row['partner_id']; ?>">
                <?= htmlspecialchars($row['partner_name']); ?>
            </a>

        <?php }else{ ?>

            <span style="color:#999;">Not Assigned</span>

        <?php } ?>
    </td>
</tr>

<tr>
    <th>Partner Mobile</th>
    <td>
        <?= !empty($row['partner_mobile']) ? htmlspecialchars($row['partner_mobile']) : "-"; ?>
    </td>
</tr>

<tr>
    <th>Commission</th>
    <td>
        <?= !empty($row['commission']) ? number_format($row['commission'],2)."%" : "-"; ?>
    </td>
</tr>
<tr>
    <th>Remarks</th>
    <td><?= nl2br(htmlspecialchars($row['remarks'])); ?></td>
</tr>

</table>

<br>

<a href="all-leads.php" class="btn">← Back</a>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>