<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

$leads = $conn->query("SELECT id, customer_name FROM leads ORDER BY customer_name ASC");

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>Upload Document</h2>
<?php

if(isset($_GET['success'])){

echo "<div style='background:#d1fae5;
color:#065f46;
padding:15px;
border-radius:8px;
margin-bottom:20px;'>

✅ Document Uploaded Successfully.

</div>";

}

?>

<form action="save-document.php" method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>Select Lead</label>

<select name="lead_id" class="form-control" required>

<option value="">Select Customer</option>

<?php while($row = $leads->fetch_assoc()){ ?>

<option value="<?= $row['id']; ?>">

<?= $row['customer_name']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>Document Type</label>

<select name="document_type" class="form-control" required>

<option value="">Select Document</option>

<option value="Aadhaar">Aadhaar Card</option>

<option value="PAN">PAN Card</option>

<option value="Salary">Salary Slip</option>

<option value="Bank">Bank Statement</option>

<option value="ITR">ITR</option>

<option value="Photo">Passport Size Photo</option>

<option value="Others">Others</option>

</select>

</div>

<div class="form-group">

<label>Select File</label>

<input
type="file"
name="document"
class="form-control"
required>

</div>

<button class="btn">

Upload Document

</button>

</form>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>