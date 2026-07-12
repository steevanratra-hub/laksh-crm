<?php

require_once "../config/config.php";
require_once "../config/auth.php";

include "../includes/header.php";

function ensureCibilLeadsTable($conn){
    $sql = "
        CREATE TABLE IF NOT EXISTS cibil_leads (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(150) NOT NULL,
            mobile VARCHAR(20) NOT NULL,
            email VARCHAR(190) NOT NULL,
            status ENUM('New','Contacted','Lead') NOT NULL DEFAULT 'New',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_cibil_leads_status (status),
            KEY idx_cibil_leads_created_at (created_at),
            KEY idx_cibil_leads_mobile (mobile),
            KEY idx_cibil_leads_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";

    return $conn->query($sql);
}

function bindCibilParams($stmt, $types, &$params){
    if($types === ""){
        return;
    }

    $bind = array();
    $bind[] = $types;
    foreach($params as $key => &$value){
        $bind[] = &$value;
    }
    call_user_func_array(array($stmt, "bind_param"), $bind);
}

function cibilLeadsUrl($page, $search, $status){
    $query = array();
    if($search !== ""){
        $query["search"] = $search;
    }
    if($status !== ""){
        $query["status"] = $status;
    }
    if($page > 1){
        $query["page"] = $page;
    }

    $queryString = http_build_query($query);
    return "cibil-leads.php".($queryString !== "" ? "?".$queryString : "");
}

ensureCibilLeadsTable($conn);

$allowedStatuses = array("New", "Contacted", "Lead");

$search = cleanInput($_GET["search"] ?? "",100);

$statusFilter = validEnum($_GET["status"] ?? "",$allowedStatuses,"");

$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if($page < 1){
    $page = 1;
}

$perPage = 10;
$keyword = "%".$search."%";
$filterSql = " WHERE (?='' OR CAST(id AS CHAR) LIKE ? OR name LIKE ? OR mobile LIKE ? OR email LIKE ?) AND (?='' OR status=?)";

$totalRecords = 0;
$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM cibil_leads".$filterSql);
if($countStmt){
    $countStmt->bind_param("sssssss",$search,$keyword,$keyword,$keyword,$keyword,$statusFilter,$statusFilter);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    if($countResult){ $countRow = $countResult->fetch_assoc(); $totalRecords = (int)$countRow["total"]; }
    $countStmt->close();
}

$totalPages = max(1, (int)ceil($totalRecords / $perPage));
if($page > $totalPages){
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;
$stmt = $conn->prepare("SELECT id, name, mobile, email, status, created_at FROM cibil_leads".$filterSql." ORDER BY id DESC LIMIT ?, ?");
if($stmt){
    $stmt->bind_param("sssssssii",$search,$keyword,$keyword,$keyword,$keyword,$statusFilter,$statusFilter,$offset,$perPage);
    $stmt->execute();
    $result = $stmt->get_result();
}else{
    $result = false;
}
?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="cibil-admin-header">
    <div>
        <h2>CIBIL Leads</h2>
        <p>Manage credit score enquiry leads submitted from the public website.</p>
    </div>
    <div class="cibil-total-card">
        <span>Total Records</span>
        <strong><?= $totalRecords; ?></strong>
    </div>
</div>

<form method="GET" class="cibil-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Search ID, name, mobile or email" value="<?= htmlspecialchars($search); ?>">

    <select name="status" class="form-control">
        <option value="">All Status</option>
        <?php foreach($allowedStatuses as $status){ ?>
        <option value="<?= htmlspecialchars($status); ?>" <?= $statusFilter === $status ? "selected" : ""; ?>><?= htmlspecialchars($status); ?></option>
        <?php } ?>
    </select>

    <button type="submit" class="btn">Search</button>
    <a href="cibil-leads.php" class="btn-sm view">Reset</a>
</form>

<div class="cibil-table-wrap">
<table class="table">
<tr>
<th>ID</th>
<th>Name</th>
<th>Mobile</th>
<th>Email</th>
<th>Status</th>
<th>Created Date</th>
<th>Action</th>
</tr>

<?php if($result && $result->num_rows > 0){ ?>
<?php while($row = $result->fetch_assoc()){
    $statusClass = "status-".strtolower($row["status"]);
?>
<tr>
<td><?= (int)$row["id"]; ?></td>
<td><?= htmlspecialchars($row["name"]); ?></td>
<td><?= htmlspecialchars($row["mobile"]); ?></td>
<td><?= htmlspecialchars($row["email"]); ?></td>
<td><span class="badge <?= htmlspecialchars($statusClass); ?>"><?= htmlspecialchars($row["status"]); ?></span></td>
<td><?= date("d M Y h:i A", strtotime($row["created_at"])); ?></td>
<td><a class="btn-sm view" href="view-cibil-lead.php?id=<?= (int)$row["id"]; ?>">View</a></td>
</tr>
<?php } ?>
<?php }else{ ?>
<tr>
<td colspan="7" class="empty-row">No CIBIL leads found.</td>
</tr>
<?php } ?>

</table>
</div>

<?php if($totalPages > 1){ ?>
<div class="pagination">
    <?php if($page > 1){ ?>
    <a href="<?= htmlspecialchars(cibilLeadsUrl($page - 1, $search, $statusFilter)); ?>">Previous</a>
    <?php } ?>

    <?php
    $startPage = max(1, $page - 2);
    $endPage = min($totalPages, $page + 2);
    for($i = $startPage; $i <= $endPage; $i++){
    ?>
    <a class="<?= $i === $page ? "active" : ""; ?>" href="<?= htmlspecialchars(cibilLeadsUrl($i, $search, $statusFilter)); ?>"><?= $i; ?></a>
    <?php } ?>

    <?php if($page < $totalPages){ ?>
    <a href="<?= htmlspecialchars(cibilLeadsUrl($page + 1, $search, $statusFilter)); ?>">Next</a>
    <?php } ?>
</div>
<?php } ?>

</div>
</div>
</div>

<style>
.cibil-admin-header{
    display:flex;
    justify-content:space-between;
    gap:20px;
    align-items:center;
    margin-bottom:22px;
}
.cibil-admin-header p{
    margin-top:6px;
    color:#64748b;
}
.cibil-total-card{
    min-width:180px;
    background:#fff;
    border-radius:14px;
    padding:18px 22px;
    box-shadow:0 8px 18px rgba(0,0,0,.06);
}
.cibil-total-card span{
    display:block;
    color:#64748b;
    font-size:13px;
    font-weight:700;
}
.cibil-total-card strong{
    display:block;
    margin-top:6px;
    color:#2563eb;
    font-size:32px;
}
.cibil-filter-form{
    margin-bottom:20px;
    display:grid;
    grid-template-columns:1fr 210px auto auto;
    gap:10px;
    align-items:center;
}
.cibil-table-wrap{
    overflow-x:auto;
}
.badge.status-new{
    background:#f59e0b;
}
.badge.status-contacted{
    background:#0ea5e9;
}
.badge.status-lead{
    background:#16a34a;
}
.empty-row{
    text-align:center;
    color:#64748b;
    font-weight:600;
}
.pagination{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:22px;
}
.pagination a{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:40px;
    height:40px;
    padding:0 14px;
    border-radius:8px;
    background:#fff;
    color:#2563eb;
    text-decoration:none;
    font-weight:700;
    box-shadow:0 4px 12px rgba(0,0,0,.06);
}
.pagination a.active,
.pagination a:hover{
    background:#2563eb;
    color:#fff;
}
@media(max-width:900px){
    .cibil-admin-header{
        align-items:flex-start;
        flex-direction:column;
    }
    .cibil-filter-form{
        grid-template-columns:1fr;
    }
}
</style>

<?php
if($stmt){
    $stmt->close();
}
include "../includes/footer.php";
?>
