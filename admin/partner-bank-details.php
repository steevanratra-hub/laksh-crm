<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

$partnersStmt=$conn->prepare("SELECT id,partner_name,mobile FROM partners ORDER BY partner_name ASC");
$partnersStmt->execute();
$partners=$partnersStmt->get_result();
$partnerId=validInt($_GET['partner_id']??null);
$selectedPartner=null;
$bankDetails=null;

if($partnerId){
    $partnerStmt=$conn->prepare("SELECT id,partner_name,mobile,email FROM partners WHERE id=? LIMIT 1");
    $partnerStmt->bind_param("i",$partnerId);
    $partnerStmt->execute();
    $selectedPartner=$partnerStmt->get_result()->fetch_assoc();
    if(!$selectedPartner){ $partnerId=null; }
    else{
        $bankStmt=$conn->prepare("SELECT * FROM partner_bank_details WHERE partner_id=? LIMIT 1");
        $bankStmt->bind_param("i",$partnerId);
        $bankStmt->execute();
        $bankDetails=$bankStmt->get_result()->fetch_assoc();
    }
}
?>
<div class="wrapper">
<?php include "../includes/sidebar.php"; ?>
<div class="main">
<?php include "../includes/topbar.php"; ?>
<main class="content">
    <div class="page-title-row bank-details-heading"><div><h2>Partner Bank Details</h2><p>Select a partner to view or update bank-account information.</p></div></div>
    <?php if(isset($_GET['saved'])){ ?><div class="alert-success">Partner bank details saved successfully.</div><?php } ?>
    <?php if(isset($_GET['error'])){ ?><div class="alert-error"><?= e($_GET['error']) ?></div><?php } ?>

    <form method="GET" class="filter-bar partner-bank-picker">
        <select name="partner_id" class="form-control" required>
            <option value="">Select Partner</option>
            <?php while($partner=$partners->fetch_assoc()){ ?><option value="<?= (int)$partner['id'] ?>" <?= $partnerId===(int)$partner['id']?'selected':'' ?>><?= e($partner['partner_name']) ?> · <?= e($partner['mobile']) ?></option><?php } ?>
        </select>
        <button class="btn" type="submit"><i class="fa-solid fa-eye"></i> View Details</button>
    </form>

    <?php if($selectedPartner){ ?>
    <section class="partner-summary-strip"><span class="partner-summary-avatar"><?= e(strtoupper(substr($selectedPartner['partner_name'],0,1))) ?></span><div><strong><?= e($selectedPartner['partner_name']) ?></strong><span><?= e($selectedPartner['mobile']) ?> · <?= e($selectedPartner['email']) ?></span></div><?php if($bankDetails && (int)$bankDetails['is_verified']===1){ ?><span class="badge approved">Verified</span><?php }else{ ?><span class="badge pending">Pending Verification</span><?php } ?></section>

    <form action="save-partner-bank-details.php" method="POST" enctype="multipart/form-data" class="lead-form-card bank-details-form">
        <input type="hidden" name="partner_id" value="<?= (int)$selectedPartner['id'] ?>">
        <div class="form-section-heading"><span><i class="fa-solid fa-building-columns"></i></span><div><h3>Bank Account Information</h3><p>Update the selected partner's commission-payment details.</p></div></div>
        <div class="form-grid">
            <div class="form-group"><label for="account_holder_name">Account Holder Name</label><input id="account_holder_name" type="text" name="account_holder_name" class="form-control" value="<?= e($bankDetails['account_holder_name']??'') ?>" required></div>
            <div class="form-group"><label for="bank_name">Bank Name</label><input id="bank_name" type="text" name="bank_name" class="form-control" value="<?= e($bankDetails['bank_name']??'') ?>" required></div>
            <div class="form-group"><label for="account_number">Account Number</label><input id="account_number" type="text" name="account_number" class="form-control" value="<?= e($bankDetails['account_number']??'') ?>" required></div>
            <div class="form-group"><label for="ifsc_code">IFSC Code</label><input id="ifsc_code" type="text" name="ifsc_code" class="form-control" maxlength="20" value="<?= e($bankDetails['ifsc_code']??'') ?>" required></div>
            <div class="form-group"><label for="upi_id">UPI ID <small>(Optional)</small></label><input id="upi_id" type="text" name="upi_id" class="form-control" value="<?= e($bankDetails['upi_id']??'') ?>"></div>
            <div class="form-group"><label for="account_type">Account Type</label><select id="account_type" name="account_type" class="form-control" required><option value="">Select Account Type</option><?php foreach(['Savings','Current','Salary','Other'] as $type){ ?><option value="<?= $type ?>" <?= ($bankDetails['account_type']??'')===$type?'selected':'' ?>><?= $type ?></option><?php } ?></select></div>
        </div>
        <div class="bank-details-notice"><i class="fa-solid fa-shield-halved"></i><span>Saving changes resets bank-detail verification to pending.</span></div>
        <div class="form-actions"><button type="submit" class="btn"><i class="fa-solid fa-floppy-disk"></i> <?= $bankDetails?'Update Bank Details':'Save Bank Details' ?></button></div>
    </form>
    <?php } ?>
</main>
</div></div>
<?php include "../includes/footer.php"; ?>
