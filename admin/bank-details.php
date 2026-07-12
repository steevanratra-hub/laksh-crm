<?php

require_once "../config/config.php";
require_once "../config/auth.php";
require_once "bank-functions.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0){
    die("Invalid Request.");
}

$stmt = $conn->prepare("SELECT * FROM banks WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Bank not found.");
}

$bank = $result->fetch_assoc();

$totalProductsStmt = $conn->prepare("SELECT COUNT(*) AS total FROM bank_loan_products WHERE bank_id=?");
$totalProductsStmt->bind_param("i", $id);
$totalProductsStmt->execute();
$totalProducts = (int)$totalProductsStmt->get_result()->fetch_assoc()['total'];

$activeProductsStmt = $conn->prepare("SELECT COUNT(*) AS total FROM bank_loan_products WHERE bank_id=? AND status='Active'");
$activeProductsStmt->bind_param("i", $id);
$activeProductsStmt->execute();
$activeProducts = (int)$activeProductsStmt->get_result()->fetch_assoc()['total'];

$totalLeads = bankGetLeadCountForBank($conn, $id);
$approvedLeads = bankGetLeadCountForBank($conn, $id, "Approved");
$rejectedLeads = bankGetLeadCountForBank($conn, $id, "Rejected");
$disbursedLeads = bankGetLeadCountForBank($conn, $id, "Disbursed");

$productsStmt = $conn->prepare("
SELECT *
FROM bank_loan_products
WHERE bank_id=?
ORDER BY id DESC
");
$productsStmt->bind_param("i", $id);
$productsStmt->execute();
$products = $productsStmt->get_result();

$logoUrl = bankLogoUrl($bank['logo']);

include "../includes/header.php";

?>
<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="page-title-row">
    <h2>Bank Details</h2>
    <div>
        <a href="all-banks.php" class="btn-sm view">All Banks</a>
        <a href="edit-bank.php?id=<?= (int)$bank['id']; ?>" class="btn-sm edit">Edit Bank</a>
        <a href="add-bank-product.php" class="btn-sm edit">Add Product</a>
    </div>
</div>

<div class="bank-profile-card">
    <div class="bank-profile-main">
        <?php if($logoUrl != ""){ ?>
            <img src="<?= bankEsc($logoUrl); ?>" class="bank-logo-large" alt="<?= bankEsc($bank['bank_name']); ?>">
        <?php }else{ ?>
            <div class="logo-placeholder-large"><?= bankEsc(strtoupper(substr($bank['bank_name'], 0, 1))); ?></div>
        <?php } ?>

        <div>
            <h3><?= bankEsc($bank['bank_name']); ?></h3>
            <p><?= bankEsc($bank['bank_code']); ?></p>
            <span class="badge <?= bankStatusClass($bank['status']); ?>"><?= bankEsc($bank['status']); ?></span>
        </div>
    </div>
</div>

<div class="cards bank-dashboard-cards">
    <div class="card-box"><h2><?= $totalProducts; ?></h2><p>Total Products</p></div>
    <div class="card-box"><h2><?= $activeProducts; ?></h2><p>Active Products</p></div>
    <div class="card-box"><h2><?= $totalLeads; ?></h2><p>Total Leads</p></div>
    <div class="card-box"><h2><?= $disbursedLeads; ?></h2><p>Disbursed Leads</p></div>
</div>

<div class="info-grid">
    <div class="info-card">
        <h4>Bank Information</h4>
        <p><strong>Bank Name:</strong> <?= bankEsc($bank['bank_name']); ?></p>
        <p><strong>Bank Code:</strong> <?= bankEsc($bank['bank_code']); ?></p>
        <p><strong>Status:</strong> <?= bankEsc($bank['status']); ?></p>
        <p><strong>Created:</strong> <?= bankEsc(date("d M Y", strtotime($bank['created_at']))); ?></p>
    </div>

    <div class="info-card">
        <h4>Contact</h4>
        <p><strong>Person:</strong> <?= bankEsc($bank['contact_person']); ?></p>
        <p><strong>Number:</strong> <?= bankEsc($bank['contact_number']); ?></p>
        <p><strong>Email:</strong> <?= bankEsc($bank['email']); ?></p>
        <p><strong>Website:</strong>
            <?php if($bank['website'] != ""){ ?>
                <a href="<?= bankEsc($bank['website']); ?>" target="_blank"><?= bankEsc($bank['website']); ?></a>
            <?php }else{ ?>
                Not added
            <?php } ?>
        </p>
    </div>

    <div class="info-card">
        <h4>Address</h4>
        <p><?= nl2br(bankEsc($bank['address'])); ?></p>
        <p><?= bankEsc($bank['city']); ?> <?= $bank['city'] != "" && $bank['state'] != "" ? ", " : ""; ?><?= bankEsc($bank['state']); ?></p>
        <p><?= bankEsc($bank['country']); ?></p>
    </div>

    <div class="info-card">
        <h4>Lead Summary</h4>
        <p><strong>Total Leads:</strong> <?= $totalLeads; ?></p>
        <p><strong>Approved Leads:</strong> <?= $approvedLeads; ?></p>
        <p><strong>Rejected Leads:</strong> <?= $rejectedLeads; ?></p>
        <p><strong>Disbursed Leads:</strong> <?= $disbursedLeads; ?></p>
    </div>
</div>

<h2 style="margin:30px 0 15px;">Loan Products</h2>

<table class="table">
<tr>
    <th>Loan Product</th>
    <th>Amount Range</th>
    <th>Interest Rate</th>
    <th>Processing Fee</th>
    <th>Eligibility</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if($products->num_rows == 0){ ?>
<tr>
    <td colspan="7">No loan products found for this bank.</td>
</tr>
<?php } ?>

<?php while($product = $products->fetch_assoc()){ ?>
<tr>
    <td>
        <?= bankEsc($product['loan_name']); ?><br>
        <small><?= bankEsc($product['loan_code']); ?></small>
    </td>
    <td><?= bankMoney($product['min_amount']); ?> - <?= bankMoney($product['max_amount']); ?></td>
    <td><?= bankMoney($product['min_interest_rate']); ?>% - <?= bankMoney($product['max_interest_rate']); ?>%</td>
    <td><?= bankMoney($product['processing_fee']); ?>%</td>
    <td>
        Income: <?= bankMoney($product['min_income']); ?><br>
        <small>Age <?= (int)$product['min_age']; ?> - <?= (int)$product['max_age']; ?> | CIBIL: <?= bankEsc($product['cibil_required']); ?></small>
    </td>
    <td><span class="badge <?= bankStatusClass($product['status']); ?>"><?= bankEsc($product['status']); ?></span></td>
    <td>
        <a class="btn-sm edit" href="edit-bank-product.php?id=<?= (int)$product['id']; ?>">Edit</a>
        <a class="btn-sm delete" href="delete-bank-product.php?id=<?= (int)$product['id']; ?>" onclick="return confirm('Delete this loan product?');">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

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

.bank-profile-card,
.info-card{
    background:#fff;
    border-radius:12px;
    padding:22px;
    box-shadow:0 8px 22px rgba(0,0,0,.08);
}

.bank-profile-main{
    display:flex;
    align-items:center;
    gap:18px;
}

.bank-profile-main h3{
    margin:0 0 6px;
    font-size:26px;
}

.bank-profile-main p{
    margin:0 0 12px;
    color:#64748b;
}

.bank-logo-large,
.logo-placeholder-large{
    width:86px;
    height:86px;
    border-radius:12px;
    object-fit:contain;
    background:#f8fafc;
    border:1px solid #e5e7eb;
}

.logo-placeholder-large{
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    font-weight:800;
    color:#2563eb;
}

.bank-dashboard-cards{
    margin-top:22px;
}

.info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:18px;
    margin-top:22px;
}

.info-card h4{
    color:#2563eb;
    margin-bottom:14px;
}

.info-card p{
    margin:8px 0;
    color:#334155;
    line-height:1.5;
}

small{
    color:#64748b;
}
</style>

<?php include "../includes/footer.php"; ?>
