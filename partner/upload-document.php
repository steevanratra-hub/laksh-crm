<?php

require_once "auth.php";

include "../includes/header.php";

$partner_id = (int)$_SESSION['partner_id'];

if(!isset($_GET['lead_id'], $_GET['document_id']) || (int)$_GET['lead_id'] <= 0 || (int)$_GET['document_id'] <= 0){
    die("Invalid Request.");
}

$lead_id = (int)$_GET['lead_id'];
$document_id = (int)$_GET['document_id'];

$stmt = $conn->prepare("
SELECT *
FROM leads
WHERE id=?
AND partner_id=?
LIMIT 1
");
$stmt->bind_param("ii", $lead_id, $partner_id);
$stmt->execute();
$leadResult = $stmt->get_result();

if($leadResult->num_rows == 0){
    die("Access Denied");
}

$lead = $leadResult->fetch_assoc();

$stmtDoc = $conn->prepare("
SELECT *
FROM documents_master
WHERE id=?
AND status='Active'
LIMIT 1
");
$stmtDoc->bind_param("i", $document_id);
$stmtDoc->execute();
$documentResult = $stmtDoc->get_result();

if($documentResult->num_rows == 0){
    die("Document type not found.");
}

$document = $documentResult->fetch_assoc();

$stmtExisting = $conn->prepare("
SELECT status, original_name, reject_reason
FROM lead_documents
WHERE lead_id=?
AND document_id=?
LIMIT 1
");
$stmtExisting->bind_param("ii", $lead_id, $document_id);
$stmtExisting->execute();
$existing = $stmtExisting->get_result()->fetch_assoc();

if($existing && $existing['status'] == "Verified"){
    die("This document is already verified.");
}

?>
<div class="wrapper">

<?php include "../includes/sidebar-partner.php"; ?>

<div class="main">

<?php include "../includes/topbar-partner.php"; ?>

<div class="content">

<div class="upload-card">
    <div class="upload-card-header"><span class="upload-hero-icon"><i class="fa-solid fa-cloud-arrow-up"></i></span><div><span class="upload-kicker">Secure document upload</span><h2>Upload Document</h2><p><?= htmlspecialchars($lead['customer_name']); ?> <span>•</span> <?= htmlspecialchars($lead['loan_type']); ?></p></div></div>

    <div class="selected-document">
        <div class="selected-document-title"><span class="document-type-icon"><i class="fa-regular fa-file-lines"></i></span><div><h3><?= htmlspecialchars($document['document_name']); ?></h3>
        <p>Code: <strong><?= htmlspecialchars($document['document_code']); ?></strong></p>
        </div></div>
        <?php if($existing){ ?>
            <p>Current Status: <strong><?= htmlspecialchars($existing['status']); ?></strong></p>
        <?php } ?>
        <?php if($existing && $existing['status'] == "Rejected" && !empty($existing['reject_reason'])){ ?>
            <div class="reject-box">
                <strong>Admin Remarks</strong>
                <p><?= nl2br(htmlspecialchars($existing['reject_reason'])); ?></p>
            </div>
        <?php } ?>
    </div>

    <form action="save-document.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="lead_id" value="<?= $lead_id; ?>">
        <input type="hidden" name="document_id" value="<?= $document_id; ?>">

        <div class="form-group">
            <label>Select File</label>
            <div class="premium-file-input"><i class="fa-solid fa-file-arrow-up"></i><div><strong>Choose a document</strong><span>PDF, JPG, JPEG or PNG · Maximum 5 MB</span></div><input type="file" name="document_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required></div>
        </div>

        <div class="partner-form-actions"><button type="submit" class="partner-action partner-action-primary"><i class="fa-solid fa-cloud-arrow-up"></i><span>Upload Document</span></button>
        <a href="documents.php?lead_id=<?= $lead_id; ?>" class="partner-action partner-action-secondary"><i class="fa-solid fa-arrow-left"></i><span>Back to Documents</span></a></div>
    </form>
</div>

</div>

</div>

</div>

<style>
.upload-card{
    max-width:680px;
    background:#fff;
    border-radius:14px;
    padding:28px;
    box-shadow:0 8px 22px rgba(0,0,0,.08);
}

.upload-card h2{
    margin-bottom:8px;
}

.upload-card > p{
    color:#64748b;
    margin-bottom:20px;
}

.selected-document{
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:18px;
    margin-bottom:22px;
    background:#f8fafc;
}

.selected-document h3{
    margin-bottom:8px;
}

.selected-document p{
    margin:6px 0;
}

.reject-box{
    margin-top:14px;
    background:#fee2e2;
    color:#991b1b;
    border-radius:10px;
    padding:12px;
}

.reject-box p{
    margin-top:6px;
    color:#991b1b;
}
</style>

<?php include "../includes/footer.php"; ?>
