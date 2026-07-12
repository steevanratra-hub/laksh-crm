<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

$search = "";
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}
$statusFilter = "";

if(isset($_GET['status'])){
    $statusFilter = trim($_GET['status']);
}
?>
<div class="wrapper">
<?php include "../includes/sidebar.php"; ?>

<div class="main">
<?php include "../includes/topbar.php"; ?>

<div class="content">

<h2>All Leads</h2>
<div style="display:flex;justify-content:flex-end;align-items:center;margin:15px 0 20px;">

<a href="export-leads.php?search=<?= urlencode($search); ?>&status=<?= urlencode($statusFilter); ?>" class="btn btn-success">
    <i class="fas fa-file-csv"></i> Export CSv
</a>        

</div>
<?php
if(isset($_GET['success'])) echo "<div style='background:#d1fae5;color:#065f46;padding:15px;border-radius:8px;margin-bottom:20px;'>✅ Lead Saved Successfully.</div>";
if(isset($_GET['updated'])) echo "<div style='background:#dbeafe;color:#1e40af;padding:15px;border-radius:8px;margin-bottom:20px;'>✏️ Lead Updated Successfully.</div>";
if(isset($_GET['deleted'])) echo "<div style='background:#fee2e2;color:#991b1b;padding:15px;border-radius:8px;margin-bottom:20px;'>🗑 Lead Deleted Successfully.</div>";
?>

<form method="GET" style="margin-bottom:20px;display:flex;gap:10px;">
    <?php if($statusFilter!=""){ ?>
<input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter); ?>">
<?php } ?>
<input type="text" name="search" class="form-control" placeholder="Search Name, Mobile or Loan Type" value="<?= htmlspecialchars($search); ?>">
<button type="submit" class="btn">Search</button>
<a href="all-leads.php" class="admin-reset-btn">Reset</a>
</form>
<?php



$totalLeads = $conn->query("SELECT COUNT(*) total FROM leads")->fetch_assoc()['total'];
$newCount = $conn->query("SELECT COUNT(*) total FROM leads WHERE status='New'")->fetch_assoc()['total'];
$contactedCount = $conn->query("SELECT COUNT(*) total FROM leads WHERE status='Contacted'")->fetch_assoc()['total'];
$documentsCount = $conn->query("SELECT COUNT(*) total FROM leads WHERE status='Documents Pending'")->fetch_assoc()['total'];
$bankCount = $conn->query("SELECT COUNT(*) total FROM leads WHERE status='Bank Processing'")->fetch_assoc()['total'];
$approvedCount = $conn->query("SELECT COUNT(*) total FROM leads WHERE status='Approved'")->fetch_assoc()['total'];
$rejectedCount = $conn->query("SELECT COUNT(*) total FROM leads WHERE status='Rejected'")->fetch_assoc()['total'];
$disbursedCount = $conn->query("SELECT COUNT(*) total FROM leads WHERE status='Disbursed'")->fetch_assoc()['total'];

?>
<div class="filter-cards">

<a href="all-leads.php" class="filter-card <?= $statusFilter=='' ? 'active-filter' : ''; ?>">
    All <span><?= $totalLeads; ?></span>
</a>

<a href="?status=New<?= $search!='' ? '&search='.urlencode($search) : ''; ?>"class="filter-card <?= $statusFilter=='New' ? 'active-filter' : ''; ?>">
    New <span><?= $newCount; ?></span>
</a>

<a href="?status=Contacted<?= $search!='' ? '&search='.urlencode($search) : ''; ?>"class="filter-card <?= $statusFilter=='Contacted' ? 'active-filter' : ''; ?>">
    Contacted <span><?= $contactedCount; ?></span>
</a>

<a href="?status=Documents Pending<?= $search!='' ? '&search='.urlencode($search) : ''; ?>"class="filter-card <?= $statusFilter=='Documents Pending' ? 'active-filter' : ''; ?>">
    Documents <span><?= $documentsCount; ?></span>
</a>

<a href="?status=Bank Processing<?= $search!='' ? '&search='.urlencode($search) : ''; ?>"class="filter-card <?= $statusFilter=='Bank Processing' ? 'active-filter' : ''; ?>">
    Bank <span><?= $bankCount; ?></span>
</a>

<a href="?status=Approved<?= $search!='' ? '&search='.urlencode($search) : ''; ?>"class="filter-card <?= $statusFilter=='Approved' ? 'active-filter' : ''; ?>">
    Approved <span><?= $approvedCount; ?></span>
</a>

<a href="?status=Rejected<?= $search!='' ? '&search='.urlencode($search) : ''; ?>"
class="filter-card <?= $statusFilter=='Rejected' ? 'active-filter' : ''; ?>">
    Rejected
    <span><?= $rejectedCount; ?></span>
</a>

<a href="?status=Disbursed<?= $search!='' ? '&search='.urlencode($search) : ''; ?>"class="filter-card <?= $statusFilter=='Disbursed' ? 'active-filter' : ''; ?>">
    Disbursed <span><?= $disbursedCount; ?></span>
</a>

</div>
<?php

if($search != "" && $statusFilter != ""){

    $stmt = $conn->prepare("
        SELECT * FROM leads
        WHERE
        (customer_name LIKE ?
        OR mobile LIKE ?
        OR alternate_mobile LIKE ?
        OR loan_type LIKE ?)
        AND status=?
        ORDER BY id DESC
    ");

    $keyword = "%".$search."%";

    $stmt->bind_param("sssss",$keyword,$keyword,$keyword,$keyword,$statusFilter);

    $stmt->execute();

    $result = $stmt->get_result();

}elseif($search != ""){

    $stmt = $conn->prepare("
        SELECT * FROM leads
        WHERE customer_name LIKE ?
        OR mobile LIKE ?
        OR alternate_mobile LIKE ?
        OR loan_type LIKE ?
        ORDER BY id DESC
    ");

    $keyword = "%".$search."%";

    $stmt->bind_param("ssss",$keyword,$keyword,$keyword,$keyword);

    $stmt->execute();

    $result = $stmt->get_result();

}elseif($statusFilter != ""){

    $stmt = $conn->prepare("
        SELECT * FROM leads
        WHERE status=?
        ORDER BY id DESC
    ");

    $stmt->bind_param("s",$statusFilter);

    $stmt->execute();

    $result = $stmt->get_result();

}else{

    $result = $conn->query("
        SELECT * FROM leads
        ORDER BY id DESC
    ");

}

?>

<table class="table">
<tr>
<th>ID</th>
<th>Name</th>
<th>Mobile</th>
<th>Loan Type</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>
<td><?= $row['id']; ?></td>
<td><?= htmlspecialchars($row['customer_name']); ?></td>
<td><?= htmlspecialchars($row['mobile']); ?></td>
<td><?= htmlspecialchars($row['loan_type']); ?></td>
<td>₹ <?= number_format($row['loan_amount']); ?></td>

<td>
<?php
$status = strtolower($row['status']);

switch($status){
    case "new": $class="new"; break;
    case "contacted": $class="contacted"; break;
    case "documents pending": $class="documents-pending"; break;
    case "bank processing": $class="bank-processing"; break;
    case "approved": $class="approved"; break;
    case "rejected": $class="rejected"; break;
    case "disbursed": $class="disbursed"; break;
    default: $class="new";
}
?>

<span class="badge <?= $class; ?>">
<?= htmlspecialchars($row['status']); ?>
</span>

</td>

<td>
<a class="btn-sm view" href="view-lead.php?id=<?= $row['id']; ?>">👁</a>
<a class="btn-sm edit" href="edit-lead.php?id=<?= $row['id']; ?>">✏️</a>
<a class="btn-sm delete" onclick="return confirm('Delete this lead?')" href="delete-lead.php?id=<?= $row['id']; ?>">🗑</a>
</td>

</tr>

<?php } ?>

</table>

</div>
</div>
</div>

<?php include "../includes/footer.php"; ?>
