<?php

require_once "../config/config.php";
require_once "../config/auth.php";
require_once "bank-functions.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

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
$errors = array();

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $fields = array(
        "bank_name",
        "bank_code",
        "contact_person",
        "contact_number",
        "email",
        "website",
        "address",
        "city",
        "state",
        "country",
        "status"
    );

    foreach($fields as $field){
        $bank[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : "";
    }

    $bank['status'] = bankValidStatus($bank['status']);

    if($bank['bank_name'] == ""){
        $errors[] = "Bank name is required.";
    }

    if($bank['bank_code'] == ""){
        $errors[] = "Bank code is required.";
    }

    if($bank['email'] != "" && !filter_var($bank['email'], FILTER_VALIDATE_EMAIL)){
        $errors[] = "Please enter a valid email address.";
    }

    if($bank['website'] != "" && !filter_var($bank['website'], FILTER_VALIDATE_URL)){
        $errors[] = "Please enter a valid website URL with http:// or https://.";
    }

    if(empty($errors)){
        $checkName = $conn->prepare("SELECT id FROM banks WHERE bank_name=? AND id<>? LIMIT 1");
        $checkName->bind_param("si", $bank['bank_name'], $id);
        $checkName->execute();

        if($checkName->get_result()->num_rows > 0){
            $errors[] = "Bank name already exists.";
        }
    }

    if(empty($errors)){
        $checkCode = $conn->prepare("SELECT id FROM banks WHERE bank_code=? AND id<>? LIMIT 1");
        $checkCode->bind_param("si", $bank['bank_code'], $id);
        $checkCode->execute();

        if($checkCode->get_result()->num_rows > 0){
            $errors[] = "Bank code already exists.";
        }
    }

    if(empty($errors)){
        $uploadError = "";
        $uploadedLogo = bankUploadLogo(isset($_FILES['logo']) ? $_FILES['logo'] : null, $bank['logo'], $uploadError);

        if($uploadedLogo === false){
            $errors[] = $uploadError;
        }else{
            $bank['logo'] = $uploadedLogo;
        }
    }

    if(empty($errors)){
        $update = $conn->prepare("
        UPDATE banks
        SET bank_name=?,
            bank_code=?,
            logo=?,
            contact_person=?,
            contact_number=?,
            email=?,
            website=?,
            address=?,
            city=?,
            state=?,
            country=?,
            status=?
        WHERE id=?
        ");
        $update->bind_param(
            "ssssssssssssi",
            $bank['bank_name'],
            $bank['bank_code'],
            $bank['logo'],
            $bank['contact_person'],
            $bank['contact_number'],
            $bank['email'],
            $bank['website'],
            $bank['address'],
            $bank['city'],
            $bank['state'],
            $bank['country'],
            $bank['status'],
            $id
        );

        if($update->execute()){
            header("Location: all-banks.php?updated=1");
            exit();
        }

        $errors[] = "Database Error: ".$update->error;
    }
}

include "../includes/header.php";

?>
<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="page-title-row">
    <h2>Edit Bank</h2>
    <a href="all-banks.php" class="btn-sm view">All Banks</a>
</div>

<?php if(!empty($errors)){ ?>
<div class="alert-danger">
    <?php foreach($errors as $error){ ?>
        <div><?= bankEsc($error); ?></div>
    <?php } ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data" class="bank-form-card">
    <input type="hidden" name="id" value="<?= (int)$id; ?>">

    <div class="form-grid">
        <div class="form-group">
            <label>Bank Name</label>
            <input type="text" name="bank_name" class="form-control" value="<?= bankEsc($bank['bank_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Bank Code</label>
            <input type="text" name="bank_code" class="form-control" value="<?= bankEsc($bank['bank_code']); ?>" required>
        </div>

        <div class="form-group">
            <label>Bank Logo (optional)</label>
            <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <?php if($bank['logo'] != ""){ ?>
                <img src="<?= bankEsc(bankLogoUrl($bank['logo'])); ?>" class="bank-logo-preview" alt="<?= bankEsc($bank['bank_name']); ?>">
            <?php } ?>
        </div>

        <div class="form-group">
            <label>Contact Person</label>
            <input type="text" name="contact_person" class="form-control" value="<?= bankEsc($bank['contact_person']); ?>">
        </div>

        <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="contact_number" class="form-control" value="<?= bankEsc($bank['contact_number']); ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= bankEsc($bank['email']); ?>">
        </div>

        <div class="form-group">
            <label>Website</label>
            <input type="url" name="website" class="form-control" value="<?= bankEsc($bank['website']); ?>" placeholder="https://example.com">
        </div>

        <div class="form-group">
            <label>City</label>
            <input type="text" name="city" class="form-control" value="<?= bankEsc($bank['city']); ?>">
        </div>

        <div class="form-group">
            <label>State</label>
            <input type="text" name="state" class="form-control" value="<?= bankEsc($bank['state']); ?>">
        </div>

        <div class="form-group">
            <label>Country</label>
            <input type="text" name="country" class="form-control" value="<?= bankEsc($bank['country']); ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Active" <?= $bank['status'] == "Active" ? "selected" : ""; ?>>Active</option>
                <option value="Inactive" <?= $bank['status'] == "Inactive" ? "selected" : ""; ?>>Inactive</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control" rows="4"><?= bankEsc($bank['address']); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">Update Bank</button>
        <a href="bank-details.php?id=<?= (int)$id; ?>" class="btn-sm view">View Details</a>
    </div>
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

.bank-logo-preview{
    display:block;
    width:80px;
    height:80px;
    object-fit:contain;
    background:#f8fafc;
    border:1px solid #e5e7eb;
    border-radius:8px;
    margin-top:10px;
}

textarea.form-control{
    min-height:110px;
    resize:vertical;
}

.form-actions{
    display:flex;
    gap:10px;
    align-items:center;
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
