<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : "";

if($search!=""){
    $stmt=$conn->prepare("SELECT * FROM partners WHERE partner_name LIKE ? OR mobile LIKE ? OR city LIKE ? ORDER BY id DESC");
    $keyword="%".$search."%";
    $stmt->bind_param("sss",$keyword,$keyword,$keyword);
    $stmt->execute();
    $result=$stmt->get_result();
}else{
    $result=$conn->query("SELECT * FROM partners ORDER BY id DESC");
}
?>
<div class="wrapper">
<?php include "../includes/sidebar.php"; ?>
<div class="main">
<?php include "../includes/topbar.php"; ?>
<div class="content">

<h2>All Partners</h2>
<?php

if(isset($_GET['success'])){

echo "<div style='background:#d1fae5;
color:#065f46;
padding:15px;
border-radius:8px;
margin-bottom:20px;'>

✅ Partner Saved Successfully.


</div>";

}

if(isset($_GET['updated'])){

echo "<div style='background:#dbeafe;
color:#1e40af;
padding:15px;
border-radius:8px;
margin-bottom:20px;'>

✏️ Partner Updated Successfully.

</div>";

}

if(isset($_GET['deleted'])){

echo "<div style='background:#fee2e2;
color:#991b1b;
padding:15px;
border-radius:8px;
margin-bottom:20px;'>

🗑️ Partner Deleted Successfully.

</div>";

}

?>



<form method="GET" style="display:flex;gap:10px;margin-bottom:20px;">
<input type="text" name="search" class="form-control" placeholder="Search Partner" value="<?= htmlspecialchars($search); ?>">
<button class="btn">Search</button>
<a href="all-partners.php" class="btn-sm view">Reset</a>
</form>

<table class="table">
<tr>
<th>ID</th><th>Partner Name</th><th>Mobile</th><th>City</th><th>Commission</th><th>Status</th><th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<?php $class=(strtolower($row['status'])=="inactive")?"rejected":"approved"; ?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= htmlspecialchars($row['partner_name']); ?></td>
<td><?= htmlspecialchars($row['mobile']); ?></td>
<td><?= htmlspecialchars($row['city']); ?></td>
<td><?= number_format((float)$row['commission'],2); ?>%</td>
<td><span class="badge <?= $class; ?>"><?= htmlspecialchars($row['status']); ?></span></td>
<td>
    <a class="btn-sm view" href="view-partner.php?id=<?= $row['id']; ?>">👁️</a>

<a class="btn-sm edit" href="edit-partner.php?id=<?= $row['id']; ?>">✏️</a>
<a class="btn-sm delete" href="delete-partner.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this partner?');">🗑</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>
</div>

<?php include "../includes/footer.php"; ?>
