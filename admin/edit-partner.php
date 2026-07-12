<?php

require_once "../config/config.php";
require_once "../config/auth.php";

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM partners WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$partner = $stmt->get_result()->fetch_assoc();

include "../includes/header.php";

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>Edit Partner</h2>

<form action="update-partner.php" method="POST">

<input type="hidden" name="id" value="<?= $partner['id']; ?>">

<div class="form-group">
<label>Partner Name</label>
<input type="text" name="partner_name" class="form-control"
value="<?= htmlspecialchars($partner['partner_name']); ?>" required>
</div>

<div class="form-group">
<label>Mobile</label>
<input type="text" name="mobile" class="form-control"
value="<?= htmlspecialchars($partner['mobile']); ?>" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?= htmlspecialchars($partner['email']); ?>">
</div>
<div class="form-group">

<label>New Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Leave blank to keep current password">

</div>

<div class="form-group">
<label>City</label>
<input type="text" name="city" class="form-control"
value="<?= htmlspecialchars($partner['city']); ?>">
</div>

<div class="form-group">
<label>State</label>
<input type="text" name="state" class="form-control"
value="<?= htmlspecialchars($partner['state']); ?>">
</div>

<div class="form-group">
<label>Commission (%)</label>
<input type="number" step="0.01" name="commission" class="form-control"
value="<?= $partner['commission']; ?>">
</div>

<div class="form-group">
<label>Status</label>

<select name="status" class="form-control">
<option value="Active" <?= $partner['status']=="Active"?"selected":""; ?>>Active</option>
<option value="Inactive" <?= $partner['status']=="Inactive"?"selected":""; ?>>Inactive</option>
</select>

</div>

<button class="btn">Update Partner</button>

</form>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>
