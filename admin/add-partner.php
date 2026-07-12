<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>Add New Partner</h2>

<form action="save-partner.php" method="POST">

<div class="form-group">
<label>Partner Name</label>
<input type="text" name="partner_name" class="form-control" required>
</div>

<div class="form-group">
<label>Mobile Number</label>
<input type="text" name="mobile" class="form-control" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>
<div class="form-group">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="form-group">
<label>City</label>
<input type="text" name="city" class="form-control">
</div>

<div class="form-group">
<label>State</label>
<input type="text" name="state" class="form-control">
</div>

<div class="form-group">
<label>Commission (%)</label>
<input type="number" step="0.01" name="commission" class="form-control">
</div>

<div class="form-group">
<label>Status</label>

<select name="status" class="form-control">
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
</select>

</div>

<button class="btn">
Save Partner
</button>

</form>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>