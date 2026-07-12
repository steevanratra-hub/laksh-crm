<?php

require_once "../config/config.php";
require_once "../config/auth.php";
require_once "bank-functions.php";

$errors = array();

$bank = array(
    "bank_name" => "",
    "bank_code" => "",
    "contact_person" => "",
    "contact_number" => "",
    "email" => "",
    "address" => "",
    "city" => "",
    "state" => "",
    "country" => "India",
    "status" => "Active"
);

if($_SERVER['REQUEST_METHOD'] == "POST"){
    foreach($bank as $key => $value){
        $bank[$key] = isset($_POST[$key]) ? trim($_POST[$key]) : "";
    }

    $bank['status'] = bankValidStatus($bank['status']);

    if($bank['bank_name'] == ""){
        $errors[] = "Bank name is required.";
    }

    if($bank['email'] != "" && !filter_var($bank['email'], FILTER_VALIDATE_EMAIL)){
        $errors[] = "Please enter a valid email address.";
    }

    if(empty($errors)){
        $checkName = $conn->prepare("SELECT id FROM banks WHERE bank_name=? LIMIT 1");
        $checkName->bind_param("s", $bank['bank_name']);
        $checkName->execute();

        if($checkName->get_result()->num_rows > 0){
            $errors[] = "Bank name already exists.";
        }
    }

    if(empty($errors)){
        $bank['bank_code'] = bankGenerateUniqueCode($conn, "banks", "bank_code", $bank['bank_name']);
    }

    $logo = "";
    if(empty($errors)){
        $uploadError = "";
        $uploadedLogo = bankUploadLogo(isset($_FILES['logo']) ? $_FILES['logo'] : null, "", $uploadError);

        if($uploadedLogo === false){
            $errors[] = $uploadError;
        }else{
            $logo = $uploadedLogo;
        }
    }

    if(empty($errors)){
        $website = "";

        $stmt = $conn->prepare("
        INSERT INTO banks
        (bank_name, bank_code, logo, contact_person, contact_number, email, website, address, city, state, country, status)
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssssssssssss",
            $bank['bank_name'],
            $bank['bank_code'],
            $logo,
            $bank['contact_person'],
            $bank['contact_number'],
            $bank['email'],
            $website,
            $bank['address'],
            $bank['city'],
            $bank['state'],
            $bank['country'],
            $bank['status']
        );

        if($stmt->execute()){
            header("Location: all-banks.php?saved=1");
            exit();
        }

        if($logo != ""){
            bankDeleteLogo($logo);
        }

        $errors[] = "Database Error: ".$stmt->error;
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
    <h2>Add Bank</h2>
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
    <div class="form-grid">
        <div class="form-group">
            <label>Bank Name</label>
            <input type="text" name="bank_name" class="form-control" value="<?= bankEsc($bank['bank_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Bank Logo (optional)</label>
            <input type="file" name="logo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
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
        <button type="submit" class="btn">Save</button>
        <button type="reset" class="btn reset-btn">Reset</button>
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

textarea.form-control{
    min-height:110px;
    resize:vertical;
}

.form-actions{
    display:flex;
    gap:10px;
}

.reset-btn{
    background:#64748b;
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
