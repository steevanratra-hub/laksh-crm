<?php
require_once "auth.php";
include "../includes/header.php";

$partner_id=(int)$_SESSION['partner_id'];
$stmt=$conn->prepare("SELECT * FROM partner_bank_details WHERE partner_id=? LIMIT 1");
$stmt->bind_param("i",$partner_id);
$stmt->execute();
$bankDetails=$stmt->get_result()->fetch_assoc();
?>
<div class="wrapper">
<?php include "../includes/sidebar-partner.php"; ?>
<div class="main">
<?php include "../includes/topbar-partner.php"; ?>
<main class="content">
    <div class="page-title-row bank-details-heading">
        <div><h2>Bank Details</h2><p>Provide the account information used for commission payments.</p></div>
        <?php if($bankDetails && ($bankDetails['verification_status']??'Pending')==='Verified'){ ?><span class="badge approved">Verified</span><?php } elseif($bankDetails && ($bankDetails['verification_status']??'Pending')==='Rejected'){ ?><span class="badge rejected">Rejected</span><?php } else { ?><span class="badge pending">Pending Verification</span><?php } ?>
    </div>

    <?php if(isset($_GET['saved'])){ ?><div class="alert-success">Bank details saved successfully.</div><?php } ?>
    <?php if(isset($_GET['error'])){ ?><div class="alert-error"><?= e($_GET['error']) ?></div><?php } ?>

    <form action="save-bank-details.php" method="POST" enctype="multipart/form-data" class="lead-form-card bank-details-form">
        <div class="form-section-heading"><span><i class="fa-solid fa-building-columns"></i></span><div><h3>Account Information</h3><p>Enter details exactly as they appear in your bank records.</p></div></div>
        <div class="form-grid">
            <div class="form-group"><label for="account_holder_name">Account Holder Name</label><input id="account_holder_name" type="text" name="account_holder_name" class="form-control" value="<?= e($bankDetails['account_holder_name']??'') ?>" required></div>
            <div class="form-group"><label for="bank_name">Bank Name</label><input id="bank_name" type="text" name="bank_name" class="form-control" value="<?= e($bankDetails['bank_name']??'') ?>" required></div>
            <div class="form-group"><label for="account_number">Account Number</label><input id="account_number" type="text" name="account_number" class="form-control" inputmode="numeric" value="<?= e($bankDetails['account_number']??'') ?>" required></div>
            <div class="form-group"><label for="ifsc_code">IFSC Code</label><input id="ifsc_code" type="text" name="ifsc_code" class="form-control" maxlength="20" value="<?= e($bankDetails['ifsc_code']??'') ?>" required></div>
            <div class="form-group"><label for="upi_id">UPI ID <small>(Optional)</small></label><input id="upi_id" type="text" name="upi_id" class="form-control" value="<?= e($bankDetails['upi_id']??'') ?>"></div>
            <div class="form-group"><label for="account_type">Account Type</label><select id="account_type" name="account_type" class="form-control" required><option value="">Select Account Type</option><?php foreach(['Savings','Current','Salary','Other'] as $type){ ?><option value="<?= $type ?>" <?= ($bankDetails['account_type']??'')===$type?'selected':'' ?>><?= $type ?></option><?php } ?></select></div>
            <div class="form-group"><label for="cancelled_cheque">Cancelled Cheque <small>(Optional)</small></label><input id="cancelled_cheque" type="file" name="cancelled_cheque" class="form-control" accept=".pdf,.jpg,.jpeg,.png"><p class="form-note">PDF, JPG, JPEG or PNG · Maximum 5 MB</p></div>
        </div>
        <?php if($bankDetails && ($bankDetails['verification_status']??'')==='Rejected' && !empty($bankDetails['rejection_reason'])){ ?><div class="reject-box"><strong>Admin Remarks</strong><p><?= nl2br(e($bankDetails['rejection_reason'])) ?></p></div><?php } ?>
        <div class="bank-details-notice"><i class="fa-solid fa-shield-halved"></i><span>Your bank information is securely used only for commission-payment processing and verification.</span></div>
        <div class="form-actions"><button type="submit" class="btn"><i class="fa-solid fa-floppy-disk"></i> <?= $bankDetails?'Update Bank Details':'Save Bank Details' ?></button></div>
    </form>
</main>
</div></div>
<?php include "../includes/footer.php"; ?>
