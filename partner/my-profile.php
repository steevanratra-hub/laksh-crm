<?php

require_once("auth.php");

include("../includes/header.php");

$partner_id = $_SESSION['partner_id'];

$stmt = $conn->prepare("
SELECT *
FROM partners
WHERE id=?
LIMIT 1
");

$stmt->bind_param("i",$partner_id);
$stmt->execute();

$result = $stmt->get_result();

$partner = $result->fetch_assoc();

?>

<div class="wrapper">

<?php include("../includes/sidebar-partner.php"); ?>

<div class="main">

<?php include("../includes/topbar-partner.php"); ?>

<div class="content">

<h2>My Profile</h2>

<?php if(isset($_GET['updated'])){ ?>

<div style="
background:#d1fae5;
color:#065f46;
padding:15px;
border-radius:8px;
margin-bottom:20px;">

✅ Profile Updated Successfully.

</div>

<?php } ?>

<form action="update-profile.php" method="POST">

<input
type="hidden"
name="id"
value="<?= $partner['id']; ?>">

<div class="form-group">

<label>Partner Name</label>

<input
type="text"
name="partner_name"
class="form-control"
value="<?= htmlspecialchars($partner['partner_name']); ?>"
required>

</div>

<div class="form-group">

<label>Mobile</label>

<input
type="text"
name="mobile"
class="form-control"
value="<?= htmlspecialchars($partner['mobile']); ?>"
required>

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($partner['email']); ?>">

</div>

<div class="form-group">

<label>City</label>

<input
type="text"
name="city"
class="form-control"
value="<?= htmlspecialchars($partner['city']); ?>">

</div>

<div class="form-group">

<label>State</label>

<input
type="text"
name="state"
class="form-control"
value="<?= htmlspecialchars($partner['state']); ?>">

</div>
<div class="form-group">

<label>Commission (%)</label>

<input
type="text"
class="form-control"
value="<?= number_format($partner['commission'],2); ?> %"
readonly>

</div>

<div class="form-group">

<label>Status</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($partner['status']); ?>"
readonly>

</div>

<br>

<button
class="btn">

Update Profile

</button>

</form>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>