<?php
require_once "../config/config.php";
require_once "../config/auth.php";
include "../includes/header.php";

$id=validInt($_GET['id']??null);
if(!$id){ header("Location: partner-bank.php"); exit; }
$stmt=$conn->prepare("SELECT pbd.*,p.partner_name,p.mobile,p.email FROM partner_bank_details pbd JOIN partners p ON p.id=pbd.partner_id WHERE pbd.id=? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$bank=$stmt->get_result()->fetch_assoc();
if(!$bank){ header("Location: partner-bank.php"); exit; }
$status=$bank['verification_status']??'Pending';
$statusClass=$status==='Verified'?'approved':($status==='Rejected'?'rejected':'pending');
?>
<div class="wrapper">
<?php include "../includes/sidebar.php"; ?>
<div class="main">
<?php include "../includes/topbar.php"; ?>
<main class="content partner-bank-view-page">
    <div class="page-title-row bank-view-title-row">
        <div>
            <span class="eyebrow-label"><i class="fa-solid fa-building-columns"></i> Partner Bank</span>
            <h2>Bank Details Review</h2>
            <p>Review submitted payment details and manage their verification.</p>
        </div>
        <a class="partner-cancel-btn bank-view-back" href="partner-bank.php"><i class="fa-solid fa-arrow-left"></i> Back to Partner Bank</a>
    </div>

    <?php if(isset($_GET['updated'])){ ?><div class="alert-success">Bank detail status updated successfully.</div><?php } ?>

    <section class="bank-review-hero" aria-label="Partner details">
        <div class="bank-review-person">
            <span class="bank-review-avatar"><?= e(strtoupper(substr($bank['partner_name'],0,1))) ?></span>
            <div>
                <span class="bank-review-kicker">Partner account</span>
                <h3><?= e($bank['partner_name']) ?></h3>
                <div class="bank-review-contact"><span><i class="fa-solid fa-phone"></i> <?= e($bank['mobile']) ?></span><?php if(!empty($bank['email'])){ ?><span><i class="fa-regular fa-envelope"></i> <?= e($bank['email']) ?></span><?php } ?></div>
            </div>
        </div>
        <div class="bank-review-status">
            <span>Verification Status</span>
            <strong class="badge <?= $statusClass ?>"><i class="fa-solid <?= $status==='Verified'?'fa-circle-check':($status==='Rejected'?'fa-circle-xmark':'fa-clock') ?>"></i> <?= e($status) ?></strong>
        </div>
    </section>

    <div class="bank-review-layout">
        <section class="lead-form-card bank-review-card">
            <div class="bank-review-card-heading">
                <span class="bank-review-heading-icon"><i class="fa-solid fa-landmark"></i></span>
                <div><h3>Submitted Bank Details</h3><p>Payment account information provided by the partner.</p></div>
            </div>
            <div class="bank-info-grid">
                <div class="bank-info-item"><span><i class="fa-regular fa-user"></i> Account Holder</span><strong><?= e($bank['account_holder_name']) ?></strong></div>
                <div class="bank-info-item"><span><i class="fa-solid fa-building-columns"></i> Bank Name</span><strong><?= e($bank['bank_name']) ?></strong></div>
                <div class="bank-info-item"><span><i class="fa-solid fa-credit-card"></i> Account Number</span><strong class="account-number-value"><?= e($bank['account_number']) ?></strong></div>
                <div class="bank-info-item"><span><i class="fa-solid fa-hashtag"></i> IFSC Code</span><strong><?= e($bank['ifsc_code']) ?></strong></div>
                <div class="bank-info-item"><span><i class="fa-solid fa-qrcode"></i> UPI ID</span><strong><?= e($bank['upi_id'] ?: 'Not provided') ?></strong></div>
                <div class="bank-info-item"><span><i class="fa-regular fa-folder-open"></i> Account Type</span><strong><?= e($bank['account_type']) ?></strong></div>
            </div>
        </section>

        <aside class="bank-review-side">
            <section class="bank-review-meta-card">
                <span class="bank-review-side-icon"><i class="fa-regular fa-calendar-check"></i></span>
                <div><span>Submitted On</span><strong><?= e(date('d M Y',strtotime($bank['created_at']))) ?></strong><small><?= e(date('h:i A',strtotime($bank['created_at']))) ?></small></div>
            </section>
            <section class="bank-review-document-card">
                <div><span class="bank-review-side-icon"><i class="fa-regular fa-file-lines"></i></span><div><h4>Cancelled Cheque</h4><p><?= !empty($bank['cancelled_cheque'])?'Supporting document uploaded.':'No supporting document uploaded.' ?></p></div></div>
                <?php if(!empty($bank['cancelled_cheque'])){ ?><a class="bank-cheque-link" href="../uploads/partner-bank-details/<?= (int)$bank['partner_id'] ?>/<?= rawurlencode($bank['cancelled_cheque']) ?>" target="_blank" rel="noopener"><i class="fa-regular fa-eye"></i> View Document</a><?php } ?>
            </section>
        </aside>
    </div>

    <?php if($status==='Rejected'&&!empty($bank['rejection_reason'])){ ?><section class="bank-rejection-note"><span><i class="fa-solid fa-circle-exclamation"></i></span><div><strong>Rejection Reason</strong><p><?= nl2br(e($bank['rejection_reason'])) ?></p></div></section><?php } ?>

    <?php if($status!=='Verified'){ ?>
    <section class="bank-review-actions-card">
        <div><span class="eyebrow-label"><i class="fa-solid fa-shield-halved"></i> Verification</span><h3>Review decision</h3><p>Verify the details when they are accurate, or add a reason before rejecting them.</p></div>
        <div class="bank-review-action-forms">
            <form action="verify-partner-bank.php" method="POST"><input type="hidden" name="id" value="<?= (int)$bank['id'] ?>"><button class="partner-bank-verify" type="submit"><i class="fa-solid fa-circle-check"></i> Verify Bank Details</button></form>
            <form action="reject-partner-bank.php" method="POST" class="reject-bank-form"><input type="hidden" name="id" value="<?= (int)$bank['id'] ?>"><input type="text" name="rejection_reason" class="form-control" placeholder="Enter rejection reason" required><button class="btn-danger" type="submit"><i class="fa-solid fa-xmark"></i> Reject</button></form>
        </div>
    </section>
    <?php } ?>
</main>
</div>
</div>
<?php include "../includes/footer.php"; ?>
