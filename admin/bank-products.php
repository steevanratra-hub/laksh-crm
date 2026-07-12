<?php

require_once "../config/config.php";
require_once "../config/auth.php";
require_once "bank-functions.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$bankFilter = isset($_GET['bank_id']) ? (int)$_GET['bank_id'] : 0;
$loanFilter = isset($_GET['loan_name']) ? trim($_GET['loan_name']) : "";
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 10;

$banksStmt = $conn->prepare("SELECT id, bank_name FROM banks ORDER BY bank_name ASC");
$banksStmt->execute();
$bankOptions = $banksStmt->get_result();

$loanNameStmt = $conn->prepare("SELECT DISTINCT loan_name FROM bank_loan_products ORDER BY loan_name ASC");
$loanNameStmt->execute();
$loanNames = $loanNameStmt->get_result();

$where = array();
$types = "";
$params = array();

if($search != ""){
    $where[] = "(blp.loan_name LIKE ? OR blp.loan_code LIKE ? OR b.bank_name LIKE ?)";
    $keyword = "%".$search."%";
    $types .= "sss";
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
}

if($bankFilter > 0){
    $where[] = "blp.bank_id=?";
    $types .= "i";
    $params[] = $bankFilter;
}

if($loanFilter != ""){
    $where[] = "blp.loan_name=?";
    $types .= "s";
    $params[] = $loanFilter;
}

$whereSql = empty($where) ? "" : "WHERE ".implode(" AND ", $where);

$countStmt = $conn->prepare("
SELECT COUNT(*) AS total
FROM bank_loan_products blp
INNER JOIN banks b ON b.id = blp.bank_id
".$whereSql);
bankBindParams($countStmt, $types, $params);
$countStmt->execute();
$totalRows = (int)$countStmt->get_result()->fetch_assoc()['total'];

list($totalPages, $page, $offset) = bankPagination($totalRows, $perPage, $page);

$stmt = $conn->prepare("
SELECT
    blp.*,
    b.bank_name,
    b.bank_code
FROM bank_loan_products blp
INNER JOIN banks b ON b.id = blp.bank_id
".$whereSql."
ORDER BY blp.id DESC
LIMIT ".$perPage." OFFSET ".$offset);
bankBindParams($stmt, $types, $params);
$stmt->execute();
$products = $stmt->get_result();

include "../includes/header.php";

?>
<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="page-title-row">
    <h2>Bank Loan Products</h2>
    <div>
        <a href="all-banks.php" class="btn-sm view">All Banks</a>
        <a href="add-bank-product.php" class="btn-sm edit">Add Product</a>
    </div>
</div>

<?php if(isset($_GET['saved'])){ ?>
<div class="alert-success">Loan product saved successfully.</div>
<?php } ?>

<?php if(isset($_GET['updated'])){ ?>
<div class="alert-success">Loan product updated successfully.</div>
<?php } ?>

<?php if(isset($_GET['deleted'])){ ?>
<div class="alert-danger">Loan product deleted successfully.</div>
<?php } ?>

<?php if(isset($_GET['blocked'])){ ?>
<div class="alert-danger">Loan product cannot be deleted because leads are linked to it.</div>
<?php } ?>

<form method="GET" class="bank-filter-form">
    <input type="text" name="search" class="form-control" placeholder="Search loan, code or bank" value="<?= bankEsc($search); ?>">

    <select name="bank_id" class="form-control">
        <option value="0">All Banks</option>
        <?php while($bank = $bankOptions->fetch_assoc()){ ?>
            <option value="<?= (int)$bank['id']; ?>" <?= $bankFilter == (int)$bank['id'] ? "selected" : ""; ?>><?= bankEsc($bank['bank_name']); ?></option>
        <?php } ?>
    </select>

    <select name="loan_name" class="form-control">
        <option value="">All Loan Types</option>
        <?php while($loan = $loanNames->fetch_assoc()){ ?>
            <option value="<?= bankEsc($loan['loan_name']); ?>" <?= $loanFilter == $loan['loan_name'] ? "selected" : ""; ?>><?= bankEsc($loan['loan_name']); ?></option>
        <?php } ?>
    </select>

    <button type="submit" class="btn">Search</button>
    <a href="bank-products.php" class="btn-sm view">Reset</a>
</form>

<table class="table">
<tr>
    <th>Bank</th>
    <th>Loan Product</th>
    <th>Amount Range</th>
    <th>Interest Rate</th>
    <th>Processing Fee</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if($products->num_rows == 0){ ?>
<tr>
    <td colspan="7">No loan products found.</td>
</tr>
<?php } ?>

<?php while($product = $products->fetch_assoc()){ ?>
<tr>
    <td>
        <?= bankEsc($product['bank_name']); ?><br>
        <small><?= bankEsc($product['bank_code']); ?></small>
    </td>
    <td>
        <?= bankEsc($product['loan_name']); ?><br>
        <small><?= bankEsc($product['loan_code']); ?></small>
    </td>
    <td><?= bankMoney($product['min_amount']); ?> - <?= bankMoney($product['max_amount']); ?></td>
    <td><?= bankMoney($product['min_interest_rate']); ?>% - <?= bankMoney($product['max_interest_rate']); ?>%</td>
    <td><?= bankMoney($product['processing_fee']); ?>%</td>
    <td><span class="badge <?= bankStatusClass($product['status']); ?>"><?= bankEsc($product['status']); ?></span></td>
    <td>
        <a class="btn-sm view" href="bank-details.php?id=<?= (int)$product['bank_id']; ?>">View</a>
        <a class="btn-sm edit" href="edit-bank-product.php?id=<?= (int)$product['id']; ?>">Edit</a>
        <a class="btn-sm delete" href="delete-bank-product.php?id=<?= (int)$product['id']; ?>" onclick="return confirm('Delete this loan product?');">Delete</a>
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
    flex-wrap:wrap;
    gap:10px;
    align-items:center;
    margin-bottom:20px;
}

.bank-filter-form .form-control{
    max-width:280px;
}

small{
    color:#64748b;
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
