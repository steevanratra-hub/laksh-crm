<?php

require_once("auth.php");

include("../includes/header.php");

?>

<div class="wrapper">

<?php include("../includes/sidebar-partner.php"); ?>

<div class="main">

<?php include("../includes/topbar-partner.php"); ?>

<div class="content">

<h2>Change Password</h2>

<?php if(isset($_GET['success'])){ ?>

<div style="background:#d1fae5;color:#065f46;padding:15px;border-radius:8px;margin-bottom:20px;">

✅ Password Changed Successfully.

</div>

<?php } ?>

<?php if(isset($_GET['error'])){ ?>

<div style="background:#fee2e2;color:#991b1b;padding:15px;border-radius:8px;margin-bottom:20px;">

❌ Invalid Current Password.

</div>

<?php } ?>

<?php if(isset($_GET['mismatch'])){ ?>

<div style="background:#fef3c7;color:#92400e;padding:15px;border-radius:8px;margin-bottom:20px;">

⚠️ New Password & Confirm Password do not match.

</div>

<?php } ?>

<form action="update-password.php" method="POST">

<div class="form-group">

<label>Current Password</label>

<input
type="password"
name="current_password"
class="form-control"
required>

</div>

<div class="form-group">

<label>New Password</label>

<input
type="password"
name="new_password"
class="form-control"
required>

</div>

<div class="form-group">

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>
<div class="form-group" style="margin-top:25px;">

<button
type="submit"
class="btn">

🔑 Change Password

</button>

<a
href="dashboard.php"
class="partner-cancel-btn">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>
