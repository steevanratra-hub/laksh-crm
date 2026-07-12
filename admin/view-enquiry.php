
<?php
require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

if(!isset($_GET['id'])){
    header("Location: contact-enquiries.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM contact_enquiries WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows==0){
    die("Enquiry not found.");
}

$row = $result->fetch_assoc();

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>View Contact Enquiry</h2>

<div class="card" style="padding:25px;">

<table class="table">

<tr>
<th width="220">Full Name</th>
<td><?= htmlspecialchars($row['full_name']); ?></td>
</tr>

<tr>
<th>Mobile Number</th>
<td><?= htmlspecialchars($row['mobile']); ?></td>
</tr>

<tr>
<th>Email</th>
<td><?= htmlspecialchars($row['email']); ?></td>
</tr>

<tr>
<th>Subject</th>
<td><?= htmlspecialchars($row['subject']); ?></td>
</tr>

<tr>
<th>Message</th>
<td><?= nl2br(htmlspecialchars($row['message'])); ?></td>
</tr>

<tr>
<th>Date</th>
<td><?= date("d M Y h:i A",strtotime($row['created_at'])); ?></td>
</tr>

</table>

<br>

<a href="contact-enquiries.php" class="btn">
← Back
</a>

</div>

</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>s
