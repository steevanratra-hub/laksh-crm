<?php

require_once "../config/config.php";
require_once "../config/auth.php";
require_once "bank-functions.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$status = isset($_GET['status']) ? trim($_GET['status']) : "";
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 10;

$allowedSort = array(
    "bank_name" => "b.bank_name",
    "bank_code" => "b.bank_code",
    "products" => "loan_products_count",
    "status" => "b.status",
    "created_at" => "b.created_at"
);

$sort = isset($_GET['sort']) && isset($allowedSort[$_GET['sort']]) ? $_GET['sort'] : "created_at";
$dir = isset($_GET['dir']) && strtolower($_GET['dir']) == "asc" ? "ASC" : "DESC";
$sortColumn = $allowedSort[$sort];

$where = array();
$types = "";
$params = array();

if($search != ""){
    $where[] = "(b.bank_name LIKE ? OR b.bank_code LIKE ? OR b.contact_person LIKE ? OR b.contact_number LIKE ? OR b.city LIKE ?)";
    $keyword = "%".$search."%";
    $types .= "sssss";
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
}

if(in_array($status, array("Active", "Inactive"))){
    $where[] = "b.status=?";
    $types .= "s";
    $params[] = $status;
}

$whereSql = empty($where) ? "" : "WHERE ".implode(" AND ", $where);

$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM banks b ".$whereSql);
bankBindParams($countStmt, $types, $params);
$countStmt->execute();
$totalRows = (int)$countStmt->get_result()->fetch_assoc()['total'];

list($totalPages, $page, $offset) = bankPagination($totalRows, $perPage, $page);

$sql = "
SELECT
    b.*,
    COALESCE(product_counts.total_products, 0) AS loan_products_count
FROM banks b
LEFT JOIN (
    SELECT bank_id, COUNT(*) AS total_products
    FROM bank_loan_products
    GROUP BY bank_id
) product_counts ON product_counts.bank_id = b.id
".$whereSql."
ORDER BY ".$sortColumn." ".$dir."
LIMIT ".$perPage." OFFSET ".$offset;

$stmt = $conn->prepare($sql);
bankBindParams($stmt, $types, $params);
$stmt->execute();
$banks = $stmt->get_result();

include "../includes/header.php";

?>
<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="page-title-row">
    <h2>All Banks</h2>
    <div>
        <a href="bank-products.php" class="btn-sm view">Loan Products</a>
        <a href="add-bank.php" class="btn-sm edit">Add Bank</a>
    </div>
</div>

<?php if(isset($_GET['saved'])){ ?>
<div class="alert-success">Bank saved successfully.</div>
<?php } ?>

<?php if(isset($_GET['updated'])){ ?>
<div class="alert-success">Bank updated successfully.</div>
<?php } ?>

<?php if(isset($_GET['deleted'])){ ?>
<div class="alert-danger">Bank deleted successfully.</div>
<?php } ?>

<?php if(isset($_GET['blocked'])){ ?>
<div class="alert-danger">Bank cannot be deleted because loan products exist.</div>
<?php } ?>

<?php if(isset($_GET['blocked_leads'])){ ?>
<div class="alert-danger">Bank cannot be deleted because leads are linked to it.</div>
<?php } ?>

<form method="GET" class="bank-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Search bank, code, contact or city" value="<?= bankEsc($search); ?>">
    <select name="status" class="form-control">
        <option value="">All Status</option>
        <option value="Active" <?= $status == "Active" ? "selected" : ""; ?>>Active</option>
        <option value="Inactive" <?= $status == "Inactive" ? "selected" : ""; ?>>Inactive</option>
    </select>
    <button type="submit" class="btn">Search</button>
    <a href="all-banks.php" class="btn-sm view">Reset</a>
</form>

<table class="table">
<tr>
    <th>Logo</th>
    <th><a class="sort-link" href="?<?= bankBuildQueryString(array("sort" => "bank_name", "dir" => $sort == "bank_name" && $dir == "ASC" ? "desc" : "asc", "page" => 1)); ?>">Bank Name</a></th>
    <th><a class="sort-link" href="?<?= bankBuildQueryString(array("sort" => "bank_code", "dir" => $sort == "bank_code" && $dir == "ASC" ? "desc" : "asc", "page" => 1)); ?>">Bank Code</a></th>
    <th><a class="sort-link" href="?<?= bankBuildQueryString(array("sort" => "products", "dir" => $sort == "products" && $dir == "ASC" ? "desc" : "asc", "page" => 1)); ?>">Loan Products</a></th>
    <th><a class="sort-link" href="?<?= bankBuildQueryString(array("sort" => "status", "dir" => $sort == "status" && $dir == "ASC" ? "desc" : "asc", "page" => 1)); ?>">Status</a></th>
    <th><a class="sort-link" href="?<?= bankBuildQueryString(array("sort" => "created_at", "dir" => $sort == "created_at" && $dir == "ASC" ? "desc" : "asc", "page" => 1)); ?>">Created Date</a></th>
    <th>Action</th>
</tr>

<?php if($banks->num_rows == 0){ ?>
<tr>
    <td colspan="7">No banks found.</td>
</tr>
<?php } ?>

<?php while($bank = $banks->fetch_assoc()){
    $logoUrl = bankLogoUrl($bank['logo']);
?>
<tr>
    <td>
        <?php if($logoUrl != ""){ ?>
            <img src="<?= bankEsc($logoUrl); ?>" class="bank-logo" alt="<?= bankEsc($bank['bank_name']); ?>">
        <?php }else{ ?>
            <span class="logo-placeholder"><?= strtoupper(substr($bank['bank_name'], 0, 1)); ?></span>
        <?php } ?>
    </td>
    <td><?= bankEsc($bank['bank_name']); ?></td>
    <td><?= bankEsc($bank['bank_code']); ?></td>
    <td><span class="product-count"><?= (int)$bank['loan_products_count']; ?></span></td>
    <td><span class="badge <?= bankStatusClass($bank['status']); ?>"><?= bankEsc($bank['status']); ?></span></td>
    <td><?= bankEsc(date("d M Y", strtotime($bank['created_at']))); ?></td>
    <td>
        <a class="btn-sm view" href="bank-details.php?id=<?= (int)$bank['id']; ?>">View</a>
        <a class="btn-sm edit" href="edit-bank.php?id=<?= (int)$bank['id']; ?>">Edit</a>
        <a class="btn-sm delete" href="delete-bank.php?id=<?= (int)$bank['id']; ?>" onclick="return confirm('Delete this bank?');">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

<?php if($totalPages > 1){ ?>
<div class="pagination">
    <?php for($i = 1; $i <= $totalPages; $i++){ ?>
        <a class="<?= $i == $page ? "active-page" : ""; ?>" href="?<?= bankBuildQueryString(array("page" => $i)); ?>"><?= $i; ?></a>
    <?php } ?>
</div>
<?php } ?>

</div>

</div>

</div>

<style>
.page-title-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:20px;
}

.bank-filter-form{
    display:flex;
    gap:10px;
    align-items:center;
    margin-bottom:20px;
}

.bank-filter-form .form-control{
    max-width:320px;
}

.bank-logo,
.logo-placeholder{
    width:46px;
    height:46px;
    border-radius:8px;
    object-fit:contain;
    background:#f8fafc;
    border:1px solid #e5e7eb;
}

.logo-placeholder{
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    color:#2563eb;
}

.product-count{
    display:inline-block;
    min-width:34px;
    text-align:center;
    padding:6px 10px;
    background:#e0f2fe;
    color:#0369a1;
    border-radius:20px;
    font-weight:700;
}

.sort-link{
    color:#fff;
    text-decoration:none;
}

.alert-success,
.alert-danger{
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
    font-weight:600;
}

.alert-success{
    background:#dcfce7;
    color:#166534;
}

.alert-danger{
    background:#fee2e2;
    color:#991b1b;
}

.pagination{
    margin-top:20px;
    display:flex;
    gap:8px;
}

.pagination a{
    background:#fff;
    border:1px solid #e5e7eb;
    color:#2563eb;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
}

.pagination a.active-page{
    background:#2563eb;
    color:#fff;
}
</style>

<?php include "../includes/footer.php"; ?>
