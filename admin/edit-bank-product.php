<?php

require_once "../config/config.php";
require_once "../config/auth.php";
require_once "bank-functions.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

if($id <= 0){
    die("Invalid Request.");
}

$stmt = $conn->prepare("SELECT * FROM bank_loan_products WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Loan product not found.");
}

$product = $result->fetch_assoc();
$errors = array();

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $fields = array(
        "bank_id",
        "loan_name",
        "loan_code",
        "min_amount",
        "max_amount",
        "min_interest_rate",
        "max_interest_rate",
        "processing_fee",
        "min_income",
        "tenure",
        "min_age",
        "max_age",
        "cibil_required",
        "documents_required",
        "description",
        "status"
    );

    foreach($fields as $field){
        $product[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : "";
    }

    $product['bank_id'] = (int)$product['bank_id'];
    $product['status'] = bankValidStatus($product['status']);
    $product['cibil_required'] = bankValidCibil($product['cibil_required']);

    $minAmount = (float)$product['min_amount'];
    $maxAmount = (float)$product['max_amount'];
    $minInterest = (float)$product['min_interest_rate'];
    $maxInterest = (float)$product['max_interest_rate'];
    $processingFee = (float)$product['processing_fee'];
    $minIncome = (float)$product['min_income'];
    $minAge = (int)$product['min_age'];
    $maxAge = (int)$product['max_age'];

    if($product['bank_id'] <= 0){
        $errors[] = "Bank is required.";
    }

    if($product['loan_name'] == ""){
        $errors[] = "Loan name is required.";
    }

    if($product['loan_code'] == ""){
        $errors[] = "Loan code is required.";
    }

    if($maxAmount < $minAmount){
        $errors[] = "Maximum amount must be greater than or equal to minimum amount.";
    }

    if($maxInterest < $minInterest){
        $errors[] = "Maximum interest must be greater than or equal to minimum interest.";
    }

    if($maxAge < $minAge){
        $errors[] = "Maximum age must be greater than or equal to minimum age.";
    }

    if(empty($errors)){
        $bankCheck = $conn->prepare("SELECT id FROM banks WHERE id=? LIMIT 1");
        $bankCheck->bind_param("i", $product['bank_id']);
        $bankCheck->execute();

        if($bankCheck->get_result()->num_rows == 0){
            $errors[] = "Selected bank does not exist.";
        }
    }

    if(empty($errors)){
        $codeCheck = $conn->prepare("SELECT id FROM bank_loan_products WHERE loan_code=? AND id<>? LIMIT 1");
        $codeCheck->bind_param("si", $product['loan_code'], $id);
        $codeCheck->execute();

        if($codeCheck->get_result()->num_rows > 0){
            $errors[] = "Loan code already exists.";
        }
    }

    if(empty($errors)){
        $update = $conn->prepare("
        UPDATE bank_loan_products
        SET bank_id=?,
            loan_name=?,
            loan_code=?,
            min_amount=?,
            max_amount=?,
            min_interest_rate=?,
            max_interest_rate=?,
            processing_fee=?,
            min_income=?,
            tenure=?,
            min_age=?,
            max_age=?,
            cibil_required=?,
            documents_required=?,
            description=?,
            status=?
        WHERE id=?
        ");
        $update->bind_param(
            "issddddddsiissssi",
            $product['bank_id'],
            $product['loan_name'],
            $product['loan_code'],
            $minAmount,
            $maxAmount,
            $minInterest,
            $maxInterest,
            $processingFee,
            $minIncome,
            $product['tenure'],
            $minAge,
            $maxAge,
            $product['cibil_required'],
            $product['documents_required'],
            $product['description'],
            $product['status'],
            $id
        );

        if($update->execute()){
            header("Location: bank-products.php?updated=1");
            exit();
        }

        $errors[] = "Database Error: ".$update->error;
    }
}

$banksStmt = $conn->prepare("SELECT id, bank_name FROM banks ORDER BY bank_name ASC");
$banksStmt->execute();
$banks = $banksStmt->get_result();

include "../includes/header.php";

?>
<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="page-title-row">
    <h2>Edit Bank Loan Product</h2>
    <a href="bank-products.php" class="btn-sm view">All Products</a>
</div>

<?php if(!empty($errors)){ ?>
<div class="alert-danger">
    <?php foreach($errors as $error){ ?>
        <div><?= bankEsc($error); ?></div>
    <?php } ?>
</div>
<?php } ?>

<form method="POST" class="bank-form-card">
    <input type="hidden" name="id" value="<?= (int)$id; ?>">

    <div class="form-grid">
        <div class="form-group">
            <label>Bank</label>
            <select name="bank_id" class="form-control" required>
                <option value="">Select Bank</option>
                <?php while($bank = $banks->fetch_assoc()){ ?>
                    <option value="<?= (int)$bank['id']; ?>" <?= (int)$product['bank_id'] == (int)$bank['id'] ? "selected" : ""; ?>><?= bankEsc($bank['bank_name']); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Loan Name</label>
            <select name="loan_name" class="form-control" required>
                <option value="">Select Loan Type</option>
                <?php foreach(bankLoanNames() as $loanName){ ?>
                    <option value="<?= bankEsc($loanName); ?>" <?= $product['loan_name'] == $loanName ? "selected" : ""; ?>><?= bankEsc($loanName); ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Loan Code</label>
            <input type="text" name="loan_code" class="form-control" value="<?= bankEsc($product['loan_code']); ?>" required>
        </div>

        <div class="form-group">
            <label>Minimum Amount</label>
            <input type="number" step="0.01" min="0" name="min_amount" class="form-control" value="<?= bankEsc($product['min_amount']); ?>" required>
        </div>

        <div class="form-group">
            <label>Maximum Amount</label>
            <input type="number" step="0.01" min="0" name="max_amount" class="form-control" value="<?= bankEsc($product['max_amount']); ?>" required>
        </div>

        <div class="form-group">
            <label>Minimum Interest (%)</label>
            <input type="number" step="0.01" min="0" name="min_interest_rate" class="form-control" value="<?= bankEsc($product['min_interest_rate']); ?>" required>
        </div>

        <div class="form-group">
            <label>Maximum Interest (%)</label>
            <input type="number" step="0.01" min="0" name="max_interest_rate" class="form-control" value="<?= bankEsc($product['max_interest_rate']); ?>" required>
        </div>

        <div class="form-group">
            <label>Processing Fee (%)</label>
            <input type="number" step="0.01" min="0" name="processing_fee" class="form-control" value="<?= bankEsc($product['processing_fee']); ?>" required>
        </div>

        <div class="form-group">
            <label>Minimum Income</label>
            <input type="number" step="0.01" min="0" name="min_income" class="form-control" value="<?= bankEsc($product['min_income']); ?>" required>
        </div>

        <div class="form-group">
            <label>Tenure</label>
            <input type="text" name="tenure" class="form-control" value="<?= bankEsc($product['tenure']); ?>" placeholder="12 to 60 months">
        </div>

        <div class="form-group">
            <label>Minimum Age</label>
            <input type="number" min="0" name="min_age" class="form-control" value="<?= bankEsc($product['min_age']); ?>" required>
        </div>

        <div class="form-group">
            <label>Maximum Age</label>
            <input type="number" min="0" name="max_age" class="form-control" value="<?= bankEsc($product['max_age']); ?>" required>
        </div>

        <div class="form-group">
            <label>CIBIL Required</label>
            <select name="cibil_required" class="form-control">
                <option value="Yes" <?= $product['cibil_required'] == "Yes" ? "selected" : ""; ?>>Yes</option>
                <option value="No" <?= $product['cibil_required'] == "No" ? "selected" : ""; ?>>No</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Active" <?= $product['status'] == "Active" ? "selected" : ""; ?>>Active</option>
                <option value="Inactive" <?= $product['status'] == "Inactive" ? "selected" : ""; ?>>Inactive</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Documents Required</label>
        <textarea name="documents_required" class="form-control" rows="4"><?= bankEsc($product['documents_required']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"><?= bankEsc($product['description']); ?></textarea>
    </div>

    <button type="submit" class="btn">Update Product</button>
</form>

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

.bank-form-card{
    background:#fff;
    border-radius:12px;
    padding:24px;
    box-shadow:0 8px 22px rgba(0,0,0,.08);
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:18px;
}

textarea.form-control{
    min-height:110px;
    resize:vertical;
}

.alert-danger{
    background:#fee2e2;
    color:#991b1b;
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
}
</style>

<?php include "../includes/footer.php"; ?>
