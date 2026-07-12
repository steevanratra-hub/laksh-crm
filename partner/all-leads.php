<?php

require_once "auth.php";

include "../includes/header.php";

$partner_id = (int)$_SESSION['partner_id'];
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : "";

function countPartnerLeads($conn, $partner_id, $status = ""){
    if($status != ""){
        $stmt = $conn->prepare("SELECT COUNT(*) total FROM leads WHERE partner_id=? AND status=?");
        $stmt->bind_param("is", $partner_id, $status);
    }else{
        $stmt = $conn->prepare("SELECT COUNT(*) total FROM leads WHERE partner_id=?");
        $stmt->bind_param("i", $partner_id);
    }
    $stmt->execute();
    return (int)$stmt->get_result()->fetch_assoc()['total'];
}

$totalLeads = countPartnerLeads($conn, $partner_id);
$newCount = countPartnerLeads($conn, $partner_id, "New");
$approvedCount = countPartnerLeads($conn, $partner_id, "Approved");
$rejectedCount = countPartnerLeads($conn, $partner_id, "Rejected");

if($search != "" && $statusFilter != ""){
    $stmt = $conn->prepare("
    SELECT *
    FROM leads
    WHERE partner_id=?
    AND (customer_name LIKE ? OR mobile LIKE ? OR alternate_mobile LIKE ? OR loan_type LIKE ?)
    AND status=?
    ORDER BY id DESC
    ");
    $keyword = "%".$search."%";
    $stmt->bind_param("isssss", $partner_id, $keyword, $keyword, $keyword, $keyword, $statusFilter);
}elseif($search != ""){
    $stmt = $conn->prepare("
    SELECT *
    FROM leads
    WHERE partner_id=?
    AND (customer_name LIKE ? OR mobile LIKE ? OR alternate_mobile LIKE ? OR loan_type LIKE ?)
    ORDER BY id DESC
    ");
    $keyword = "%".$search."%";
    $stmt->bind_param("issss", $partner_id, $keyword, $keyword, $keyword, $keyword);
}elseif($statusFilter != ""){
    $stmt = $conn->prepare("
    SELECT *
    FROM leads
    WHERE partner_id=?
    AND status=?
    ORDER BY id DESC
    ");
    $stmt->bind_param("is", $partner_id, $statusFilter);
}else{
    $stmt = $conn->prepare("
    SELECT *
    FROM leads
    WHERE partner_id=?
    ORDER BY id DESC
    ");
    $stmt->bind_param("i", $partner_id);
}

$stmt->execute();
$result = $stmt->get_result();

$totalDocsStmt = $conn->prepare("
SELECT COUNT(*) AS total
FROM documents_master
WHERE status='Active'
");
$totalDocsStmt->execute();
$totalDocs = (int)$totalDocsStmt->get_result()->fetch_assoc()['total'];

?>
<div class="wrapper">

<?php include "../includes/sidebar-partner.php"; ?>

<div class="main">

<?php include "../includes/topbar-partner.php"; ?>

<div class="content">

<h2>My Leads</h2>

<div class="filter-cards">
    <a href="all-leads.php" class="filter-card <?= $statusFilter == '' ? 'active-filter' : ''; ?>">All <span><?= $totalLeads; ?></span></a>
    <a href="?status=New<?= $search != '' ? '&search='.urlencode($search) : ''; ?>" class="filter-card <?= $statusFilter == 'New' ? 'active-filter' : ''; ?>">New <span><?= $newCount; ?></span></a>
    <a href="?status=Approved<?= $search != '' ? '&search='.urlencode($search) : ''; ?>" class="filter-card <?= $statusFilter == 'Approved' ? 'active-filter' : ''; ?>">Approved <span><?= $approvedCount; ?></span></a>
    <a href="?status=Rejected<?= $search != '' ? '&search='.urlencode($search) : ''; ?>" class="filter-card <?= $statusFilter == 'Rejected' ? 'active-filter' : ''; ?>">Rejected <span><?= $rejectedCount; ?></span></a>
</div>

<form method="GET" style="margin:20px 0;display:flex;gap:10px;">
    <?php if($statusFilter != ""){ ?>
        <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter); ?>">
    <?php } ?>

    <input type="text" name="search" class="form-control" placeholder="Search Name, Mobile or Loan Type" value="<?= htmlspecialchars($search); ?>">
    <button class="btn">Search</button>
    <a href="all-leads.php" class="partner-reset-btn">Reset</a>
</form>

<table class="table">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Mobile</th>
    <th>Loan</th>
    <th>Status</th>
    <th>Documents</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){
    $status = strtolower($row['status']);
    $class = "new";

    switch($status){
        case "approved":
            $class = "approved";
            break;
        case "rejected":
            $class = "rejected";
            break;
        case "contacted":
            $class = "contacted";
            break;
        case "documents pending":
            $class = "documents-pending";
            break;
        case "bank processing":
            $class = "bank-processing";
            break;
        case "disbursed":
            $class = "disbursed";
            break;
    }

    $stmtDoc = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM lead_documents
    WHERE lead_id=?
    AND status IN('Uploaded','Verified')
    ");
    $stmtDoc->bind_param("i", $row['id']);
    $stmtDoc->execute();
    $uploadedDocs = (int)$stmtDoc->get_result()->fetch_assoc()['total'];
?>
<tr>
    <td><?= (int)$row['id']; ?></td>
    <td><?= htmlspecialchars($row['customer_name']); ?></td>
    <td><?= htmlspecialchars($row['mobile']); ?></td>
    <td><?= htmlspecialchars($row['loan_type']); ?></td>
    <td><span class="badge <?= $class; ?>"><?= htmlspecialchars($row['status']); ?></span></td>
    <td>
        <?php if($row['status'] == 'Documents Pending'){ ?>
        <div class="lead-document-action">
            <span class="document-count"><?= $uploadedDocs; ?>/<?= $totalDocs; ?></span>
            <a class="lead-documents-btn" href="documents.php?lead_id=<?= (int)$row['id']; ?>"><i class="fa-regular fa-folder-open"></i><span>Documents</span></a>
        </div>
        <?php }else{ ?>
        <span>Not Available Yet</span>
        <?php } ?>
    </td>
    <td>
        <a class="lead-view-btn" href="view-lead.php?id=<?= (int)$row['id']; ?>">View</a>
    </td>
</tr>
<?php } ?>

</table>

</div>

</div>

</div>

<style>
.document-count{
    display:inline-block;
    padding:6px 12px;
    background:#2563eb;
    color:#fff;
    border-radius:20px;
    font-weight:600;
    margin-right:8px;
}
</style>

<?php include "../includes/footer.php"; ?>
