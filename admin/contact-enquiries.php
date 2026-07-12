<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

$search = cleanInput($_GET['search'] ?? '',100);

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>Contact Enquiries</h2>

<?php
if(isset($_GET['deleted']))
echo "<div style='background:#fee2e2;color:#991b1b;padding:15px;border-radius:8px;margin-bottom:20px;'>🗑 Enquiry Deleted Successfully.</div>";
?>

<form method="GET" style="margin-bottom:20px;display:flex;gap:10px;">

<input type="text"
name="search"
class="form-control"
placeholder="Search Name or Mobile"
value="<?= htmlspecialchars($search) ?>">

<button type="submit" class="btn">Search</button>

<a href="contact-enquiries.php" class="btn-sm view">Reset</a>

</form>

<?php

if($search!=""){

$stmt=$conn->prepare("SELECT * FROM contact_enquiries
WHERE full_name LIKE ?
OR mobile LIKE ?
OR email LIKE ?
OR subject LIKE ?
ORDER BY id DESC");

$keyword="%".$search."%";

$stmt->bind_param("ssss",$keyword,$keyword,$keyword,$keyword);

$stmt->execute();

$result=$stmt->get_result();

}else{

$result=$conn->query("SELECT * FROM contact_enquiries ORDER BY id DESC");

}

?>

<table class="table">

<tr>

<th>ID</th>

<th>Name</th>

<th>Mobile</th>

<th>Email</th>

<th>Subject</th>

<th>Date</th>

<th>Action</th>

</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['full_name']); ?></td>

<td><?= htmlspecialchars($row['mobile']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= htmlspecialchars($row['subject']); ?></td>

<td><?= date("d-m-Y",strtotime($row['created_at'])); ?></td>

<td>

<a class="btn-sm view"
href="view-enquiry.php?id=<?= $row['id']; ?>">👁</a>

<a class="btn-sm delete"
onclick="return confirm('Delete this enquiry?')"
href="delete-enquiry.php?id=<?= $row['id']; ?>">🗑</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>
