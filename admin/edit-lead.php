<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM leads WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

$row = $result->fetch_assoc();

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>Edit Lead</h2>

<form action="update-lead.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<div class="form-group">
<label>Customer Name</label>
<input type="text" name="customer_name" class="form-control"
value="<?= htmlspecialchars($row['customer_name']); ?>">
</div>

<div class="form-group">
<label>Mobile</label>
<input type="text" name="mobile" class="form-control"
value="<?= htmlspecialchars($row['mobile']); ?>">
</div>

<div class="form-group">
<label>Loan Type</label>

<select name="loan_type" class="form-control">

<option <?= $row['loan_type']=="Personal Loan"?"selected":""; ?>>Personal Loan</option>

<option <?= $row['loan_type']=="Home Loan"?"selected":""; ?>>Home Loan</option>

<option <?= $row['loan_type']=="Business Loan"?"selected":""; ?>>Business Loan</option>

<option <?= $row['loan_type']=="Car Loan"?"selected":""; ?>>Car Loan</option>

<option <?= $row['loan_type']=="Education Loan"?"selected":""; ?>>Education Loan</option>

<option <?= $row['loan_type']=="Mortgage Loan"?"selected":""; ?>>Mortgage Loan</option>

<option <?= $row['loan_type']=="Gold Loan"?"selected":""; ?>>Gold Loan</option>

<option <?= $row['loan_type']=="LAP"?"selected":""; ?>>LAP</option>

</select>

</div>

<div class="form-group">

<label>Loan Amount</label>

<input
type="number"
name="loan_amount"
class="form-control"
value="<?= $row['loan_amount']; ?>">

</div>
<div class="form-group">

<label>Assign Partner</label>

<select name="partner_id" class="form-control">

<option value="">Select Partner</option>

<?php

$partners = mysqli_query($conn,"SELECT id, partner_name FROM partners WHERE status='Active' ORDER BY partner_name ASC");

while($partner = mysqli_fetch_assoc($partners)){

?>

<option value="<?= $partner['id']; ?>" <?= ($row['partner_id']==$partner['id']) ? "selected" : ""; ?>>

<?= htmlspecialchars($partner['partner_name']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>Status</label>

<select name="status" class="form-control">

<option value="New" <?= $row['status']=="New"?"selected":""; ?>>New</option>

<option value="Contacted" <?= $row['status']=="Contacted"?"selected":""; ?>>Contacted</option>

<option value="Documents Pending" <?= $row['status']=="Documents Pending"?"selected":""; ?>>Documents Pending</option>

<option value="Bank Processing" <?= $row['status']=="Bank Processing"?"selected":""; ?>>Bank Processing</option>

<option value="Approved" <?= $row['status']=="Approved"?"selected":""; ?>>Approved</option>

<option value="Rejected" <?= $row['status']=="Rejected"?"selected":""; ?>>Rejected</option>

<option value="Disbursed" <?= $row['status']=="Disbursed"?"selected":""; ?>>Disbursed</option>

</select>

</div>

<button class="btn">

Update Lead

</button>

</form>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>
